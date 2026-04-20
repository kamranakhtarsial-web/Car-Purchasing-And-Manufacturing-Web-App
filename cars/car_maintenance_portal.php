<?php
// Database Configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "car_maintenance";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create tables if not exists
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL,
    password VARCHAR(255) NOT NULL
)";

$conn->query($sql);

$sql = "CREATE TABLE IF NOT EXISTS inquiries (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    car_make VARCHAR(30) NOT NULL,
    car_model VARCHAR(30) NOT NULL,
    car_year INT(4) NOT NULL,
    service_type VARCHAR(50) NOT NULL,
    preferred_date DATE NOT NULL,
    message TEXT,
    status ENUM('pending', 'confirmed', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$conn->query($sql);

// Add admin user if not exists
$admin_check = $conn->query("SELECT * FROM users WHERE username='admin'");
if ($admin_check->num_rows == 0) {
    $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password) VALUES ('admin', '$hashed_password')");
}

session_start();

// Handle login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $login_error = "Invalid password";
        }
    } else {
        $login_error = "User not found";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_logged_in']);
    session_destroy();
    header("Location: ?");
    exit;
}

// Handle inquiry submission
if (isset($_POST['submit_inquiry'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $car_make = $_POST['car_make'];
    $car_model = $_POST['car_model'];
    $car_year = $_POST['car_year'];
    $service_type = $_POST['service_type'];
    $preferred_date = $_POST['preferred_date'];
    $message = $_POST['message'];
    
    $sql = "INSERT INTO inquiries (name, email, phone, car_make, car_model, car_year, service_type, preferred_date, message) 
            VALUES ('$name', '$email', '$phone', '$car_make', '$car_model', '$car_year', '$service_type', '$preferred_date', '$message')";
    
    if ($conn->query($sql)) {
        $success_message = "Inquiry submitted successfully! We'll contact you soon.";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

// Handle inquiry update
if (isset($_POST['update_inquiry'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    $sql = "UPDATE inquiries SET status='$status' WHERE id=$id";
    
    if ($conn->query($sql)) {
        $admin_success = "Inquiry updated successfully";
    } else {
        $admin_error = "Error updating inquiry: " . $conn->error;
    }
}

// Get all inquiries for admin
$inquiries = [];
if (isset($_SESSION['admin_logged_in'])) {
    $result = $conn->query("SELECT * FROM inquiries ORDER BY created_at DESC");
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $inquiries[] = $row;
        }
    }
}
// Handle inquiry status check by user
if (isset($_POST['check_status'])) {
    $identifier = trim($_POST['status_identifier']);
    $check_sql = "SELECT * FROM inquiries WHERE email='$identifier' OR phone='$identifier' ORDER BY created_at DESC LIMIT 1";
    $check_result = $conn->query($check_sql);
    if ($check_result->num_rows > 0) {
        $status_result = $check_result->fetch_assoc();
    } else {
        $status_error = "No inquiry found with the provided email or phone number.";
    }
}
// Close connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Maintenance Portal</title>
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 10px;
            font-size: 28px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 20px;
        }
        
        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        nav ul li a:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .hero {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(rgba(44, 62, 80, 0.9), rgba(44, 62, 80, 0.8)), url('https://images.unsplash.com/photo-1580273916550-e323be2ae537?ixlib=rb-4.0.3') no-repeat center center/cover;
            color: white;
            margin-bottom: 40px;
            border-radius: 10px;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: var(--secondary);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 16px;
        }
        
        .btn:hover {
            background: #2980b9;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid white;
        }
        
        .btn-outline:hover {
            background: white;
            color: var(--secondary);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 40px;
            color: var(--primary);
            font-size: 2rem;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
            margin-bottom: 30px;
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--secondary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .service-card {
            text-align: center;
            padding: 30px 20px;
        }
        
        .service-card i {
            font-size: 48px;
            color: var(--secondary);
            margin-bottom: 20px;
        }
        
        .service-card h3 {
            margin-bottom: 15px;
            color: var(--primary);
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .status-pending {
            background: rgba(243, 156, 18, 0.1);
            color: var(--warning);
        }
        
        .status-confirmed {
            background: rgba(39, 174, 96, 0.1);
            color: var(--success);
        }
        
        .status-completed {
            background: rgba(52, 152, 219, 0.1);
            color: var(--secondary);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background: var(--primary);
            color: white;
            font-weight: 600;
        }
        
        tr:hover {
            background: #f9f9f9;
        }
        
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: rgba(39, 174, 96, 0.1);
            border-left: 4px solid var(--success);
            color: var(--success);
        }
        
        .alert-error {
            background: rgba(231, 76, 60, 0.1);
            border-left: 4px solid var(--danger);
            color: var(--danger);
        }
        
        .login-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
        }
        
        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            nav ul {
                margin-top: 20px;
                justify-content: center;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                <i class="fas fa-car"></i>
                AutoCare Center
            </div>
            <nav>
                <ul>
                    <li><a href="#"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="#services"><i class="fas fa-tools"></i> Services</a></li>
                    <li><a href="#inquiry"><i class="fas fa-calendar-check"></i> Book Service</a></li>
                    <?php if(isset($_SESSION['admin_logged_in'])): ?>
                        <li><a href="?logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    <?php else: ?>
                        <li><a href="#admin"><i class="fas fa-lock"></i> Admin</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <section class="hero">
            <h1>Professional Car Maintenance Services</h1>
            <p>Keep your vehicle running smoothly with our expert technicians and state-of-the-art equipment. Schedule your service today!</p>
            <a href="#inquiry" class="btn btn-outline"><i class="fas fa-calendar-alt"></i> Book Appointment</a>
        </section>
        
        <section id="services">
            <h2 class="section-title">Our Services</h2>
            <div class="grid">
                <div class="card service-card">
                    <i class="fas fa-oil-can"></i>
                    <h3>Oil Change</h3>
                    <p>Regular oil changes to keep your engine running smoothly and extend its lifespan.</p>
                </div>
                <div class="card service-card">
                    <i class="fas fa-tire"></i>
                    <h3>Tire Services</h3>
                    <p>Rotation, balancing, alignment, and replacement services for optimal performance.</p>
                </div>
                <div class="card service-card">
                    <i class="fas fa-bolt"></i>
                    <h3>Battery Check</h3>
                    <p>Comprehensive battery testing and replacement to prevent unexpected breakdowns.</p>
                </div>
                <div class="card service-card">
                    <i class="fas fa-car-battery"></i>
                    <h3>Brake Service</h3>
                    <p>Inspection, repair and replacement of brake components for your safety.</p>
                </div>
            </div>
        </section>
        
        <section id="inquiry">
            <h2 class="section-title">Schedule Maintenance</h2>
            <div class="card">
                <?php if(isset($success_message)): ?>
                    <div class="alert alert-success">
                        <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($error_message)): ?>
                    <div class="alert alert-error">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="grid">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="car_make">Car Make</label>
                            <input type="text" id="car_make" name="car_make" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="car_model">Car Model</label>
                            <input type="text" id="car_model" name="car_model" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="car_year">Car Year</label>
                            <input type="number" id="car_year" name="car_year" min="1990" max="2023" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="service_type">Service Type</label>
                        <select id="service_type" name="service_type" class="form-control" required>
                            <option value="">Select a service</option>
                            <option value="Oil Change">Oil Change</option>
                            <option value="Tire Rotation">Tire Rotation</option>
                            <option value="Brake Inspection">Brake Inspection</option>
                            <option value="Battery Check">Battery Check</option>
                            <option value="Engine Tune-up">Engine Tune-up</option>
                            <option value="Transmission Service">Transmission Service</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="grid">
                        <div class="form-group">
                            <label for="preferred_date">Preferred Date</label>
                            <input type="date" id="preferred_date" name="preferred_date" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="preferred_time">Preferred Time</label>
                            <select id="preferred_time" class="form-control">
                                <option value="morning">Morning (8am-12pm)</option>
                                <option value="afternoon">Afternoon (12pm-4pm)</option>
                                <option value="evening">Evening (4pm-6pm)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Additional Information</label>
                        <textarea id="message" name="message" class="form-control" rows="4" placeholder="Any specific issues or requests..."></textarea>
                    </div>
                    
                    <button type="submit" name="submit_inquiry" class="btn">
                        <i class="fas fa-paper-plane"></i> Submit Inquiry
                    </button>
                </form>
            </div>
        </section>
		<section id="check-status">
    <h2 class="section-title">Check Your Inquiry Status</h2>
    <div class="card">
        <form method="POST">
            <div class="form-group">
                <label for="status_identifier">Enter Email or Phone Number</label>
                <input type="text" id="status_identifier" name="status_identifier" class="form-control" placeholder="e.g. john@example.com or 03001234567" required>
            </div>
            <button type="submit" name="check_status" class="btn"><i class="fas fa-search"></i> Check Status</button>
        </form>

        <?php if(isset($status_result)): ?>
            <div class="alert alert-success" style="margin-top: 20px;">
                <strong>Latest Inquiry Found:</strong><br>
                Name: <?php echo $status_result['name']; ?><br>
                Service: <?php echo $status_result['service_type']; ?><br>
                Preferred Date: <?php echo $status_result['preferred_date']; ?><br>
                Status: <strong><?php echo ucfirst($status_result['status']); ?></strong>
            </div>
        <?php elseif(isset($status_error)): ?>
            <div class="alert alert-error" style="margin-top: 20px;"><?php echo $status_error; ?></div>
        <?php endif; ?>
    </div>
</section>
        
        <section id="admin">
            <h2 class="section-title">Admin Panel</h2>
            
            <?php if(isset($_SESSION['admin_logged_in'])): ?>
                <div class="card">
                    <div class="admin-header">
                        <h2>Manage Maintenance Inquiries</h2>
                        <a href="?logout" class="btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                    
                    <?php if(isset($admin_success)): ?>
                        <div class="alert alert-success">
                            <?php echo $admin_success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($admin_error)): ?>
                        <div class="alert alert-error">
                            <?php echo $admin_error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(count($inquiries) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($inquiries as $inquiry): ?>
                                    <tr>
                                        <td><?php echo $inquiry['id']; ?></td>
                                        <td>
                                            <?php echo $inquiry['name']; ?><br>
                                            <small><?php echo $inquiry['email']; ?></small><br>
                                            <small><?php echo $inquiry['phone']; ?></small>
                                        </td>
                                        <td>
                                            <?php echo $inquiry['car_year']; ?> <?php echo $inquiry['car_make']; ?> <?php echo $inquiry['car_model']; ?>
                                        </td>
                                        <td><?php echo $inquiry['service_type']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($inquiry['preferred_date'])); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $inquiry['status']; ?>">
                                                <?php echo ucfirst($inquiry['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="id" value="<?php echo $inquiry['id']; ?>">
                                                <select name="status" onchange="this.form.submit()" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;">
                                                    <option value="pending" <?php echo $inquiry['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="confirmed" <?php echo $inquiry['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                    <option value="completed" <?php echo $inquiry['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                </select>
                                                <input type="hidden" name="update_inquiry">
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-success">
                            No inquiries found.
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="card login-container">
                    <h2 style="text-align: center; margin-bottom: 20px;">Admin Login</h2>
                    
                    <?php if(isset($login_error)): ?>
                        <div class="alert alert-error">
                            <?php echo $login_error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="login" class="btn">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </section>
    </div>
    
    <footer>
        <div class="container">
            <p>&copy; 2023 AutoCare Center. All rights reserved.</p>
            <p>Professional Car Maintenance Services</p>
        </div>
    </footer>
    
    <script>
        // Set min date for preferred date (today)
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('preferred_date').min = today;
        });
    </script>
</body>
</html>