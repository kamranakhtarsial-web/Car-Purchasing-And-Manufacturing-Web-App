<?php
mysqli_report(MYSQLI_REPORT_OFF);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dealer = array(
    'name' => 'Kamran Akhtar',
    'phone' => '+923246206023',
    'wa' => '923246206023',
    'email' => 'kamranakhtarsial@gmail.com',
    'location' => 'Lahore, Pakistan'
);

$servername = getenv('MYSQLHOST') ?: "localhost";
$dbport = (int)(getenv('MYSQLPORT') ?: 3306);
$dbuser = getenv('MYSQLUSER') ?: "root";
$dbpass = getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : "";
$dbname = getenv('MAINT_DB_NAME') ?: "car_maintenance";

$conn = @new mysqli($servername, $dbuser, $dbpass, '', $dbport);
if ($conn->connect_error) {
    die("Database connection failed: " . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8'));
}
$conn->set_charset("utf8mb4");
$conn->query("CREATE DATABASE IF NOT EXISTS `car_maintenance` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$conn->select_db($dbname);

$conn->query("CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS `inquiries` (
    `id` INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(80) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(25) NOT NULL,
    `car_make` VARCHAR(40) NOT NULL,
    `car_model` VARCHAR(50) NOT NULL,
    `car_year` INT(4) NOT NULL,
    `service_type` VARCHAR(60) NOT NULL,
    `preferred_date` DATE NOT NULL,
    `preferred_time` VARCHAR(25) NOT NULL DEFAULT 'morning',
    `message` TEXT NULL,
    `status` ENUM('pending', 'confirmed', 'completed') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$colChk = $conn->query("SHOW COLUMNS FROM `inquiries` LIKE 'preferred_time'");
if ($colChk && $colChk->num_rows === 0) {
    $conn->query("ALTER TABLE `inquiries` ADD COLUMN `preferred_time` VARCHAR(25) NOT NULL DEFAULT 'morning' AFTER `preferred_date`");
}

$adminChk = $conn->query("SELECT `id` FROM `users` WHERE `username` = 'admin' LIMIT 1");
if ($adminChk && $adminChk->num_rows === 0) {
    $hashedPass = password_hash('admin123', PASSWORD_DEFAULT);
    $seedStmt = $conn->prepare("INSERT INTO `users` (`username`, `password`) VALUES (?, ?)");
    $defaultAdmin = 'admin';
    $seedStmt->bind_param('ss', $defaultAdmin, $hashedPass);
    $seedStmt->execute();
    $seedStmt->close();
}

$loginError = '';
$successMessage = '';
$errorMessage = '';
$adminSuccess = '';
$adminError = '';
$statusResult = null;
$statusError = '';

if (isset($_GET['logout'])) {
    unset($_SESSION['admin_logged_in']);
    header("Location: car_maintenance_portal.php#admin");
    exit;
}

if (isset($_POST['login'])) {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $conn->prepare("SELECT `id`, `username`, `password` FROM `users` WHERE `username` = ? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['maintenance_admin'] = $user['username'];
        } else {
            $loginError = "Invalid username or password.";
        }
    } else {
        $loginError = "Invalid username or password.";
    }
    $stmt->close();
}

if (isset($_POST['submit_inquiry'])) {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $carMake = trim((string)($_POST['car_make'] ?? ''));
    $carModel = trim((string)($_POST['car_model'] ?? ''));
    $carYear = (int)($_POST['car_year'] ?? date('Y'));
    $serviceType = trim((string)($_POST['service_type'] ?? ''));
    $preferredDate = trim((string)($_POST['preferred_date'] ?? ''));
    $preferredTime = trim((string)($_POST['preferred_time'] ?? 'morning'));
    $message = trim((string)($_POST['message'] ?? ''));

    if ($name === '' || $email === '' || $phone === '' || $carMake === '' || $carModel === '' || $serviceType === '' || $preferredDate === '') {
        $errorMessage = "Please complete all required booking fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO `inquiries` (`name`, `email`, `phone`, `car_make`, `car_model`, `car_year`, `service_type`, `preferred_date`, `preferred_time`, `message`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssssissss', $name, $email, $phone, $carMake, $carModel, $carYear, $serviceType, $preferredDate, $preferredTime, $message);
        if ($stmt->execute()) {
            $successMessage = "Service booking submitted successfully! Reference #" . $conn->insert_id . " is now Pending.";
        } else {
            $errorMessage = "Could not submit booking. Please try again.";
        }
        $stmt->close();
    }
}

if (isset($_POST['update_inquiry']) && isset($_SESSION['admin_logged_in'])) {
    $id = (int)($_POST['id'] ?? 0);
    $status = (string)($_POST['status'] ?? 'pending');
    $allowedStatuses = array('pending', 'confirmed', 'completed');
    if ($id > 0 && in_array($status, $allowedStatuses, true)) {
        $stmt = $conn->prepare("UPDATE `inquiries` SET `status` = ? WHERE `id` = ?");
        $stmt->bind_param('si', $status, $id);
        if ($stmt->execute()) {
            $adminSuccess = "Inquiry #" . $id . " updated to " . ucfirst($status) . ".";
        } else {
            $adminError = "Failed to update inquiry status.";
        }
        $stmt->close();
    }
}

if (isset($_POST['check_status'])) {
    $identifier = trim((string)($_POST['status_identifier'] ?? ''));
    if ($identifier !== '') {
        $stmt = $conn->prepare("SELECT * FROM `inquiries` WHERE `email` = ? OR `phone` = ? ORDER BY `created_at` DESC LIMIT 1");
        $stmt->bind_param('ss', $identifier, $identifier);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $statusResult = $res->fetch_assoc();
        } else {
            $statusError = "No maintenance inquiry found matching that email or phone number.";
        }
        $stmt->close();
    }
}

$inquiries = array();
if (isset($_SESSION['admin_logged_in'])) {
    $res = $conn->query("SELECT * FROM `inquiries` ORDER BY `created_at` DESC");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $inquiries[] = $row;
        }
    }
}
$conn->close();

$servicesList = array(
    array('icon' => 'fa-oil-can', 'title' => 'Oil Change', 'price' => 'From PKR 6,500', 'desc' => 'Fully synthetic oil replacement, genuine filter swap, and fluid top-up.'),
    array('icon' => 'fa-car-battery', 'title' => 'Battery Check', 'price' => 'From PKR 2,500', 'desc' => 'Alternator load testing, terminal cleaning, and battery health diagnostics.'),
    array('icon' => 'fa-compact-disc', 'title' => 'Brake Inspection', 'price' => 'From PKR 8,000', 'desc' => 'Brake pad, rotor wear check, and hydraulic fluid bleed for safe stopping.'),
    array('icon' => 'fa-cogs', 'title' => 'Engine Tune-up', 'price' => 'From PKR 12,000', 'desc' => 'OBD-II computerized scan, spark plugs, throttle body, and injector service.')
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoCare Center — Vehicle Maintenance Portal | Lahore, Pakistan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="adms/plugins/fontawesome-free/css/all.min.css">
    <style>
        :root {
            --navy: #0F172A;
            --slate: #1E293B;
            --surface: #F8FAFC;
            --amber: #D97706;
            --amber-bright: #F59E0B;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--surface);
            color: var(--navy);
            overflow-x: hidden;
        }
        h1, h2, h3, h4, .brand-font { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        section[id], div[id] { scroll-margin-top: 86px; }
        .bg-navy { background-color: var(--navy) !important; }
        .text-navy { color: var(--navy) !important; }
        .text-amber { color: var(--amber) !important; }
        .text-amber-bright { color: var(--amber-bright) !important; }
        .top-contact-bar {
            background-color: #090E1A;
            color: #CBD5E1;
            font-size: 0.82rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .top-contact-bar a { color: #E2E8F0; text-decoration: none; }
        .top-contact-bar a:hover { color: var(--amber-bright); }
        .logo-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--amber), var(--amber-bright));
            color: var(--navy);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-amber {
            background: linear-gradient(135deg, var(--amber), var(--amber-bright));
            color: var(--navy);
            border: none;
            font-weight: 600;
        }
        .btn-amber:hover { color: var(--navy); transform: translateY(-2px); }
        .btn-navy { background-color: var(--navy); color: #FFFFFF; border: none; }
        .btn-navy:hover { background-color: var(--slate); color: #FFFFFF; }
        .hero-section {
            background: radial-gradient(circle at 80% 25%, rgba(217, 119, 6, 0.18), transparent 45%),
                        linear-gradient(135deg, #0F172A, #1E293B);
            color: #FFFFFF;
            padding: 58px 0;
        }
        .service-card {
            border-radius: 14px;
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.1) !important;
            border-color: var(--amber) !important;
        }
        .service-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(217, 119, 6, 0.12);
            color: var(--amber);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
    </style>
</head>
<body>
    <div class="top-contact-bar py-2">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span><i class="fas fa-user-tie text-amber-bright me-1"></i><strong><?php echo htmlspecialchars($dealer['name'], ENT_QUOTES, 'UTF-8'); ?></strong></span>
                <a href="tel:<?php echo $dealer['phone']; ?>"><i class="fas fa-phone-alt text-amber-bright me-1"></i><?php echo $dealer['phone']; ?></a>
                <a href="https://wa.me/<?php echo $dealer['wa']; ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp text-success me-1"></i>WhatsApp</a>
                <a href="mailto:<?php echo $dealer['email']; ?>" class="d-none d-sm-inline"><i class="fas fa-envelope text-amber-bright me-1"></i><?php echo $dealer['email']; ?></a>
            </div>
            <div><i class="fas fa-map-marker-alt text-amber-bright me-1"></i><?php echo htmlspecialchars($dealer['location'], ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top bg-navy border-bottom border-secondary border-opacity-25">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bolder fs-4 brand-font" href="index.php">
                <span class="logo-badge"><i class="fas fa-tools"></i></span>
                <span>Auto<span class="text-amber-bright">Care</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#maintNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="maintNav">
                <ul class="navbar-nav ms-auto gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-arrow-left me-1"></i>Showroom</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#inquiry">Book Service</a></li>
                    <li class="nav-item"><a class="nav-link" href="#check-status">Track Status</a></li>
                    <li class="nav-item"><a class="nav-link" href="#admin">Workshop Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge rounded-pill px-3 py-2 mb-3 hero-item" style="background:rgba(245,158,11,0.16); color:#F59E0B;">
                        <i class="fas fa-wrench me-1"></i> CERTIFIED SERVICE &amp; DIAGNOSTICS CENTER
                    </span>
                    <h1 class="display-5 fw-bolder mb-3 hero-item">Keep Your Vehicle Performing at Peak Condition</h1>
                    <p class="lead text-light opacity-75 mb-4 hero-item">Schedule preventive maintenance, brake inspections, and diagnostics online with clear PKR estimates and live job tracking in Lahore, Pakistan.</p>
                    <div class="d-flex flex-wrap gap-2 hero-item">
                        <a href="#inquiry" class="btn btn-amber btn-lg px-4"><i class="fas fa-calendar-check me-2"></i>Book Appointment</a>
                        <a href="#check-status" class="btn btn-outline-light btn-lg px-4"><i class="fas fa-search me-2"></i>Track Status</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 rounded-4 p-4 text-dark shadow-lg hero-item">
                        <div class="small text-uppercase fw-bold text-amber mb-1">Workshop Contact Desk</div>
                        <h3 class="h5 fw-bold mb-2"><?php echo htmlspecialchars($dealer['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <div class="small text-muted mb-3"><i class="fas fa-map-marker-alt text-amber me-1"></i><?php echo htmlspecialchars($dealer['location'], ENT_QUOTES, 'UTF-8'); ?></div>
                        <div class="d-grid gap-2">
                            <a href="tel:<?php echo $dealer['phone']; ?>" class="btn btn-navy btn-sm"><i class="fas fa-phone-alt me-2"></i><?php echo $dealer['phone']; ?></a>
                            <a href="https://wa.me/<?php echo $dealer['wa']; ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm"><i class="fab fa-whatsapp me-2"></i>WhatsApp Workshop</a>
                            <a href="mailto:<?php echo $dealer['email']; ?>" class="btn btn-outline-dark btn-sm"><i class="fas fa-envelope me-2"></i><?php echo $dealer['email']; ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="services">
        <div class="container">
            <h2 class="fw-bolder mb-1">Workshop Service Packages</h2>
            <p class="text-muted mb-4">Select a package to pre-fill the booking form below.</p>
            <div class="row g-3">
                <?php foreach($servicesList as $svc): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="card service-card h-100 border shadow-sm p-4" data-service="<?php echo htmlspecialchars($svc['title'], ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="service-icon mb-3"><i class="fas <?php echo htmlspecialchars($svc['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i></div>
                            <h3 class="h5 fw-bold mb-2"><?php echo htmlspecialchars($svc['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <div><span class="badge rounded-pill mb-2 px-3 py-2" style="background:#FEF3C7; color:#92400E;"><?php echo htmlspecialchars($svc['price'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                            <p class="small text-muted mb-0"><?php echo htmlspecialchars($svc['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-4" id="inquiry">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h2 class="h4 fw-bolder mb-1">Schedule Maintenance</h2>
                        <p class="text-muted small mb-4">Reserve your workshop bay in Lahore with instant ticket reference.</p>

                        <?php if($successMessage !== ''): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                        <?php if($errorMessage !== ''): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label small fw-semibold">Full Name</label>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label small fw-semibold">Email Address</label>
                                    <input type="email" id="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="0324-6206023" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="car_make" class="form-label small fw-semibold">Car Make</label>
                                    <input type="text" id="car_make" name="car_make" class="form-control" placeholder="Toyota, Honda, Suzuki" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="car_model" class="form-label small fw-semibold">Car Model</label>
                                    <input type="text" id="car_model" name="car_model" class="form-control" placeholder="Corolla, Civic, Cultus" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="car_year" class="form-label small fw-semibold">Model Year</label>
                                    <input type="number" id="car_year" name="car_year" min="1990" max="<?php echo (int)date('Y') + 1; ?>" value="<?php echo (int)date('Y'); ?>" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label for="service_type" class="form-label small fw-semibold">Service Type</label>
                                    <select id="service_type" name="service_type" class="form-select" required>
                                        <option value="">Select a service</option>
                                        <option value="Oil Change">Oil Change (From PKR 6,500)</option>
                                        <option value="Tire Rotation">Tire Rotation &amp; Alignment (From PKR 4,500)</option>
                                        <option value="Brake Inspection">Brake Inspection (From PKR 8,000)</option>
                                        <option value="Battery Check">Battery Check (From PKR 2,500)</option>
                                        <option value="Engine Tune-up">Engine Tune-up (From PKR 12,000)</option>
                                        <option value="Transmission Service">Transmission Service (From PKR 15,000)</option>
                                        <option value="Other">Other / Custom Diagnostics</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="preferred_date" class="form-label small fw-semibold">Preferred Date</label>
                                    <input type="date" id="preferred_date" name="preferred_date" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="preferred_time" class="form-label small fw-semibold">Preferred Slot</label>
                                    <select id="preferred_time" name="preferred_time" class="form-select">
                                        <option value="morning">Morning (8:00 AM - 12:00 PM)</option>
                                        <option value="afternoon">Afternoon (12:00 PM - 4:00 PM)</option>
                                        <option value="evening">Evening (4:00 PM - 6:00 PM)</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label small fw-semibold">Notes / Symptoms</label>
                                    <textarea id="message" name="message" class="form-control" rows="3" placeholder="Describe any vibration, warning lights, or special requests..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" name="submit_inquiry" class="btn btn-amber px-4"><i class="fas fa-paper-plane me-2"></i>Submit Booking</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5" id="check-status">
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                        <h2 class="h4 fw-bolder mb-1">Track Inquiry Status</h2>
                        <p class="text-muted small mb-3">Enter your email or phone number to view your latest service status.</p>
                        <form method="POST">
                            <div class="mb-3">
                                <label for="status_identifier" class="form-label small fw-semibold">Email or Phone Number</label>
                                <input type="text" id="status_identifier" name="status_identifier" class="form-control" placeholder="e.g. 0303-7465512" required>
                            </div>
                            <button type="submit" name="check_status" class="btn btn-navy w-100"><i class="fas fa-search me-2"></i>Check Status</button>
                        </form>

                        <?php if($statusResult !== null): ?>
                            <div class="alert alert-success mt-3 mb-0">
                                <strong>Booking #<?php echo (int)$statusResult['id']; ?> Found</strong><br>
                                Customer: <?php echo htmlspecialchars($statusResult['name'], ENT_QUOTES, 'UTF-8'); ?><br>
                                Vehicle: <?php echo (int)$statusResult['car_year'].' '.htmlspecialchars($statusResult['car_make'].' '.$statusResult['car_model'], ENT_QUOTES, 'UTF-8'); ?><br>
                                Service: <?php echo htmlspecialchars($statusResult['service_type'], ENT_QUOTES, 'UTF-8'); ?><br>
                                Date: <?php echo htmlspecialchars($statusResult['preferred_date'], ENT_QUOTES, 'UTF-8'); ?> (<?php echo htmlspecialchars(ucfirst($statusResult['preferred_time']), ENT_QUOTES, 'UTF-8'); ?>)<br>
                                Status: <span class="badge bg-dark"><?php echo ucfirst($statusResult['status']); ?></span>
                            </div>
                        <?php elseif($statusError !== ''): ?>
                            <div class="alert alert-danger mt-3 mb-0"><?php echo htmlspecialchars($statusError, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-navy text-light">
                        <div class="small text-amber-bright fw-bold text-uppercase mb-1">Need Urgent Assistance?</div>
                        <h3 class="h5 fw-bold mb-2">Contact <?php echo htmlspecialchars($dealer['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="small text-secondary mb-3">Showroom &amp; Service Center · <?php echo htmlspecialchars($dealer['location'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <div class="small d-grid gap-2">
                            <a href="tel:<?php echo $dealer['phone']; ?>" class="text-light text-decoration-none"><i class="fas fa-phone-alt text-amber-bright me-2"></i><?php echo $dealer['phone']; ?></a>
                            <a href="https://wa.me/<?php echo $dealer['wa']; ?>" target="_blank" rel="noopener" class="text-light text-decoration-none"><i class="fab fa-whatsapp text-success me-2"></i>WhatsApp <?php echo $dealer['phone']; ?></a>
                            <a href="mailto:<?php echo $dealer['email']; ?>" class="text-light text-decoration-none"><i class="fas fa-envelope text-amber-bright me-2"></i><?php echo $dealer['email']; ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4" id="admin">
        <div class="container">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <?php if(isset($_SESSION['admin_logged_in'])): ?>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 class="h4 fw-bolder mb-0">Workshop Inquiries Console</h2>
                            <span class="text-muted small">Manage incoming customer maintenance requests</span>
                        </div>
                        <a href="?logout=1" class="btn btn-navy btn-sm"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                    </div>

                    <?php if($adminSuccess !== ''): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($adminSuccess, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                    <?php if($adminError !== ''): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($adminError, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>

                    <?php if(count($inquiries) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Customer</th>
                                        <th>Vehicle</th>
                                        <th>Service</th>
                                        <th>Schedule</th>
                                        <th>Status</th>
                                        <th>Update</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($inquiries as $inq): ?>
                                        <tr>
                                            <td><?php echo (int)$inq['id']; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($inq['name'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($inq['email'], ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars($inq['phone'], ENT_QUOTES, 'UTF-8'); ?></small>
                                            </td>
                                            <td><?php echo (int)$inq['car_year'].' '.htmlspecialchars($inq['car_make'].' '.$inq['car_model'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($inq['service_type'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($inq['preferred_date'])); ?> (<?php echo htmlspecialchars(ucfirst($inq['preferred_time']), ENT_QUOTES, 'UTF-8'); ?>)</td>
                                            <td><span class="badge bg-secondary"><?php echo ucfirst($inq['status']); ?></span></td>
                                            <td>
                                                <form method="POST">
                                                    <input type="hidden" name="id" value="<?php echo (int)$inq['id']; ?>">
                                                    <input type="hidden" name="update_inquiry" value="1">
                                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                        <option value="pending" <?php echo $inq['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="confirmed" <?php echo $inq['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                        <option value="completed" <?php echo $inq['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                    </select>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info mb-0">No service inquiries recorded yet.</div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="mx-auto" style="max-width:420px;">
                        <h2 class="h4 fw-bolder text-center mb-1">Workshop Admin Sign In</h2>
                        <p class="text-muted small text-center mb-3">Sign in to confirm or complete customer maintenance bookings.</p>
                        <?php if($loginError !== ''): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label small fw-semibold">Username</label>
                                <input type="text" id="username" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <input type="password" id="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-amber w-100"><i class="fas fa-lock me-2"></i>Sign In to Console</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer class="bg-navy text-light py-4 mt-5">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small text-secondary">
            <span>&copy; <?php echo date('Y'); ?> AutoCare Center — <?php echo htmlspecialchars($dealer['name'], ENT_QUOTES, 'UTF-8'); ?> (<?php echo htmlspecialchars($dealer['location'], ENT_QUOTES, 'UTF-8'); ?>).</span>
            <span><?php echo $dealer['phone']; ?> · <?php echo $dealer['email']; ?> · All prices in PKR</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/motion@latest/dist/motion.js"></script>
    <script>
        (function() {
            var dateInput = document.getElementById('preferred_date');
            if (dateInput) {
                dateInput.min = new Date().toISOString().split('T')[0];
            }
            document.querySelectorAll('.service-card').forEach(function(card) {
                card.addEventListener('click', function() {
                    var svc = this.getAttribute('data-service');
                    var select = document.getElementById('service_type');
                    if (select) select.value = svc;
                    document.getElementById('inquiry').scrollIntoView({ behavior: 'smooth' });
                });
            });
            if (window.Motion) {
                window.Motion.animate('.hero-item', { opacity: [0, 1], y: [18, 0] }, { duration: 0.55, delay: window.Motion.stagger(0.08) });
            }
        })();
    </script>
</body>
</html>
