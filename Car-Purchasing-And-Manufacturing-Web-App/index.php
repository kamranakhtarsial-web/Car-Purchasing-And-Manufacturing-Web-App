<?php
mysqli_report(MYSQLI_REPORT_OFF);

$dealer = array(
    'name' => 'Kamran Akhtar',
    'phone' => '+923246206023',
    'wa' => '923246206023',
    'email' => 'kamranakhtarsial@gmail.com',
    'location' => 'Lahore, Pakistan'
);

function format_pkr_full($amount){
    return 'PKR '.number_format((float)$amount, 0);
}

function format_pkr_short($amount){
    $val = (float)$amount;
    if($val >= 10000000){
        return 'Rs. '.number_format($val / 10000000, 2).' Crore';
    }
    if($val >= 100000){
        return 'Rs. '.number_format($val / 100000, 2).' Lac';
    }
    return 'PKR '.number_format($val, 0);
}

function parse_pkr_budget($raw){
    $str = strtolower(trim((string)$raw));
    if($str === ''){
        return 0.0;
    }
    $clean = str_replace(array(',', 'pkr', 'rs.', 'rs', ' '), '', $str);
    if(preg_match('/^([0-9]+(?:\.[0-9]+)?)(crore|cr)$/', $clean, $m)){
        return (float)$m[1] * 10000000;
    }
    if(preg_match('/^([0-9]+(?:\.[0-9]+)?)(lac|lakh|l)$/', $clean, $m)){
        return (float)$m[1] * 100000;
    }
    $digits = preg_replace('/[^0-9.]/', '', $clean);
    if($digits === '' || !is_numeric($digits)){
        return 0.0;
    }
    $val = (float)$digits;
    if($val > 0 && $val < 1000){
        return $val * 100000;
    }
    return $val;
}

function resolve_vehicle_gallery($imgPath, $brand, $model, $carType){
    $local = __DIR__.'/'.ltrim((string)$imgPath, '/');
    if(!empty($imgPath) && is_file($local)){
        $extImg = ltrim((string)$imgPath, '/');
    }else{
        $needle = strtolower($brand.' '.$model);
        if(strpos($needle, 'fortuner') !== false) $extImg = 'assets/images/toyota-fortuner.jpg';
        elseif(strpos($needle, 'civic') !== false || strpos($needle, 'yaris') !== false) $extImg = 'assets/images/honda-civic.jpg';
        elseif(strpos($needle, 'glc') !== false || strpos($needle, 'mercedes') !== false || strpos($needle, 'tucson') !== false) $extImg = 'assets/images/mercedes-glc.jpg';
        elseif(strpos($needle, 'tesla') !== false || strpos($needle, 'model 3') !== false) $extImg = 'assets/images/tesla-model3.jpg';
        elseif(strpos($needle, 'mustang') !== false || strpos($needle, 'ford') !== false) $extImg = 'assets/images/ford-mustang.jpg';
        elseif(strpos($needle, 'i8') !== false || strpos($needle, 'bmw') !== false) $extImg = 'assets/images/bmw-i8.jpg';
        else $extImg = 'assets/images/toyota-corolla.jpg';
    }
    $isSuv = (stripos($carType, 'SUV') !== false || stripos($model, 'Fortuner') !== false || stripos($model, 'GLC') !== false || stripos($model, 'Tucson') !== false);
    return array(
        'exterior' => $extImg,
        'interior' => $isSuv ? 'assets/images/interior-suv.jpg' : 'assets/images/interior-sedan.jpg',
        'side' => $isSuv ? 'assets/images/side-suv.jpg' : 'assets/images/side-sedan.jpg'
    );
}

$fallbackVehicles = array(
    array('id'=>101,'brand'=>'Suzuki','car_type'=>'Hatchback','model'=>'Cultus VXL 1.0','model_year'=>2025,'engine_type'=>'998cc Petrol K10B','transmission_type'=>'5-Speed Manual','technology'=>'ABS Braking, Dual Airbags, Keyless Entry, Power Windows','variant'=>'Solid White — VXL','mileage'=>'8500','mv_number'=>'MV-LHR-3102','plate_number'=>'LEH-25-2090','engine_number'=>'K10B-441092','chasis_number'=>'MA3EUA-221045','price'=>3950000,'image_path'=>'assets/images/toyota-corolla.jpg'),
    array('id'=>102,'brand'=>'Toyota','car_type'=>'Sedan','model'=>'Yaris ATIV X 1.5','model_year'=>2025,'engine_type'=>'1496cc Petrol Dual VVT-i','transmission_type'=>'CVT Automatic','technology'=>'Smart Entry, Auto Climate Control, Eco Idle, Hill Start Assist','variant'=>'Attitude White — 1.5 CVT','mileage'=>'4200','mv_number'=>'MV-LHR-4520','plate_number'=>'LEA-25-5820','engine_number'=>'2NR-7712091','chasis_number'=>'NSP151-884120','price'=>5850000,'image_path'=>'assets/images/honda-civic.jpg'),
    array('id'=>103,'brand'=>'Toyota','car_type'=>'Sedan','model'=>'Corolla Altis Grande 1.8','model_year'=>2025,'engine_type'=>'1800cc Petrol Dual VVT-i','transmission_type'=>'7-Speed CVT Automatic','technology'=>'Toyota Safety Sense, 9-inch Infotainment, Push Start, Cruise Control','variant'=>'Super White — X Package','mileage'=>'1200','mv_number'=>'MV-LHR-8821','plate_number'=>'LEA-25-4410','engine_number'=>'2ZR-9941201','chasis_number'=>'NZE170-8834120','price'=>7550000,'image_path'=>'assets/images/toyota-corolla.jpg'),
    array('id'=>104,'brand'=>'Hyundai','car_type'=>'Sports-Utility Vehicle (SUV)','model'=>'Tucson AWD Ultimate','model_year'=>2025,'engine_type'=>'1999cc Petrol MPI','transmission_type'=>'6-Speed Automatic','technology'=>'Panoramic Sunroof, Blind Spot Monitor, Wireless Charger, Smart Tailgate','variant'=>'Polar White — AWD Ultimate','mileage'=>'3100','mv_number'=>'MV-LHR-6190','plate_number'=>'LEC-25-8850','engine_number'=>'G4NA-884120','chasis_number'=>'KMHJ38-990214','price'=>8850000,'image_path'=>'assets/images/mercedes-glc.jpg'),
    array('id'=>105,'brand'=>'Honda','car_type'=>'Sedan','model'=>'Civic RS 1.5L Turbo','model_year'=>2025,'engine_type'=>'1500cc Petrol VTEC Turbo','transmission_type'=>'CVT Automatic','technology'=>'Honda Sensing ADAS, Bose Audio, Wireless Charging, LaneWatch','variant'=>'Sonic Grey Pearl','mileage'=>'3400','mv_number'=>'MV-LHR-7150','plate_number'=>'LEB-25-7723','engine_number'=>'L15B-7741209','chasis_number'=>'FE165-3301948','price'=>9890000,'image_path'=>'assets/images/honda-civic.jpg'),
    array('id'=>106,'brand'=>'Toyota','car_type'=>'Sports-Utility Vehicle (SUV)','model'=>'Fortuner G 2.7 VVTi','model_year'=>2025,'engine_type'=>'2700cc Petrol','transmission_type'=>'6-Speed Automatic','technology'=>'Paddle Shifters, Rear Camera, Dual-Zone Climate, Hill Assist','variant'=>'Attitude Black Metallic','mileage'=>'500','mv_number'=>'MV-ISB-4092','plate_number'=>'ICT-25-9012','engine_number'=>'2TR-4410982','chasis_number'=>'TGN156-7712045','price'=>14500000,'image_path'=>'assets/images/toyota-fortuner.jpg')
);

$brands = array();
$carTypes = array();
$transmissions = array();
$vehicles = array();
$stats = array('available' => 0, 'brands' => 0, 'models' => 0, 'sold' => 0);
$dbConnected = false;

$dbHost = getenv('MYSQLHOST') ?: 'localhost';
$dbPort = (int)(getenv('MYSQLPORT') ?: 3306);
$dbUser = getenv('MYSQLUSER') ?: 'root';
$dbPass = getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : '';
$dbName = getenv('ADMS_DB_NAME') ?: 'adms_db';
$conn = @new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
if(!$conn->connect_error){
    $dbConnected = true;
    $conn->set_charset('utf8mb4');

    $bRes = $conn->query("SELECT `id`, `name` FROM `brand_list` WHERE `delete_flag` = 0 AND `status` = 1 ORDER BY `name` ASC");
    if($bRes){
        while($row = $bRes->fetch_assoc()){
            $brands[] = $row;
        }
    }

    $tRes = $conn->query("SELECT `id`, `name` FROM `car_type_list` WHERE `delete_flag` = 0 AND `status` = 1 ORDER BY `name` ASC");
    if($tRes){
        while($row = $tRes->fetch_assoc()){
            $carTypes[] = $row;
        }
    }

    $sRes = $conn->query("SELECT
        (SELECT COUNT(*) FROM `vehicle_list` WHERE `delete_flag` = 0 AND `status` = 0) AS available_count,
        (SELECT COUNT(*) FROM `brand_list` WHERE `delete_flag` = 0 AND `status` = 1) AS brand_count,
        (SELECT COUNT(*) FROM `model_list` WHERE `delete_flag` = 0 AND `status` = 1) AS model_count,
        (SELECT COUNT(*) FROM `vehicle_list` WHERE `delete_flag` = 0 AND `status` = 1) AS sold_count");
    if($sRes && $sRow = $sRes->fetch_assoc()){
        $stats['available'] = (int)$sRow['available_count'];
        $stats['brands'] = (int)$sRow['brand_count'];
        $stats['models'] = (int)$sRow['model_count'];
        $stats['sold'] = (int)$sRow['sold_count'];
    }

    $vSql = "SELECT v.*, m.model, m.engine_type, m.transmission_type, m.technology, m.image_path, m.model_year,
                    b.id AS brand_id, b.name AS brand, ct.id AS car_type_id, ct.name AS car_type
             FROM `vehicle_list` v
             INNER JOIN `model_list` m ON v.model_id = m.id
             INNER JOIN `brand_list` b ON m.brand_id = b.id
             INNER JOIN `car_type_list` ct ON m.car_type_id = ct.id
             WHERE v.status = 0 AND v.delete_flag = 0 AND m.delete_flag = 0
             ORDER BY v.price ASC";
    $vRes = $conn->query($vSql);
    if($vRes){
        while($row = $vRes->fetch_assoc()){
            $row['gallery'] = resolve_vehicle_gallery(isset($row['image_path']) ? $row['image_path'] : '', $row['brand'], $row['model'], $row['car_type']);
            $row['model_year'] = isset($row['model_year']) ? (int)$row['model_year'] : 2025;
            $vehicles[] = $row;
        }
    }
    $conn->close();
}

if(count($vehicles) < 3){
    $existingPlates = array();
    foreach($vehicles as $v){
        $existingPlates[$v['plate_number']] = true;
    }
    foreach($fallbackVehicles as $fv){
        if(!isset($existingPlates[$fv['plate_number']])){
            $fv['gallery'] = resolve_vehicle_gallery($fv['image_path'], $fv['brand'], $fv['model'], $fv['car_type']);
            $vehicles[] = $fv;
        }
    }
    $stats['available'] = max($stats['available'], count($vehicles));
    $stats['brands'] = max($stats['brands'], 8);
    $stats['models'] = max($stats['models'], count($vehicles));
}

foreach($vehicles as $v){
    $tr = trim((string)$v['transmission_type']);
    if($tr !== '' && !in_array($tr, $transmissions, true)){
        $transmissions[] = $tr;
    }
}
sort($transmissions);

$filterPriceRaw = isset($_GET['target_price']) ? trim((string)$_GET['target_price']) : '';
$targetPrice = parse_pkr_budget($filterPriceRaw);
$filterBrand = isset($_GET['brand']) ? trim((string)$_GET['brand']) : '';
$filterType = isset($_GET['type']) ? trim((string)$_GET['type']) : '';
$filterTrans = isset($_GET['transmission']) ? trim((string)$_GET['transmission']) : '';
$filterQuery = isset($_GET['q']) ? trim((string)$_GET['q']) : '';

$attributeMatched = array();
foreach($vehicles as $v){
    if($filterBrand !== '' && strcasecmp($v['brand'], $filterBrand) !== 0) continue;
    if($filterType !== '' && strcasecmp($v['car_type'], $filterType) !== 0) continue;
    if($filterTrans !== '' && stripos($v['transmission_type'], $filterTrans) === false) continue;
    if($filterQuery !== ''){
        $haystack = strtolower($v['brand'].' '.$v['model'].' '.$v['car_type'].' '.$v['variant'].' '.$v['engine_type'].' '.$v['transmission_type'].' '.$v['technology']);
        if(strpos($haystack, strtolower($filterQuery)) === false) continue;
    }
    $attributeMatched[] = $v;
}

$bestMatches = array();
$relatedMatches = array();

if($targetPrice > 0){
    $scored = array();
    foreach($attributeMatched as $v){
        $price = (float)$v['price'];
        $diff = $price - $targetPrice;
        $absDiff = abs($diff);
        $pctDiff = $absDiff / $targetPrice;
        if($pctDiff <= 0.05){
            $v['match_badge'] = 'Exact Match';
            $v['match_class'] = 'bg-success text-white';
        }elseif($diff <= 0){
            $v['match_badge'] = 'Within Budget';
            $v['match_class'] = 'bg-primary text-white';
        }else{
            $v['match_badge'] = 'Slightly Above Budget';
            $v['match_class'] = 'bg-warning text-dark';
        }
        $v['_abs_diff'] = $absDiff;
        $v['_pct_diff'] = $pctDiff;
        $scored[] = $v;
    }

    usort($scored, function($a, $b){
        return $a['_abs_diff'] <=> $b['_abs_diff'];
    });

    foreach($scored as $item){
        if($item['_pct_diff'] <= 0.12 && count($bestMatches) < 3){
            $bestMatches[] = $item;
        }elseif($item['_pct_diff'] <= 0.28){
            $relatedMatches[] = $item;
        }
    }

    if(count($bestMatches) === 0 && count($scored) > 0){
        $bestMatches[] = $scored[0];
        for($k = 1; $k < count($scored) && count($relatedMatches) < 6; $k++){
            $relatedMatches[] = $scored[$k];
        }
    }
}else{
    $bestMatches = $attributeMatched;
}

$hasActiveFilter = ($targetPrice > 0 || $filterBrand !== '' || $filterType !== '' || $filterTrans !== '' || $filterQuery !== '');

function render_vehicle_card($car, $dealer){
    $payload = htmlspecialchars(json_encode(array(
        'brand' => $car['brand'],
        'model' => $car['model'],
        'car_type' => $car['car_type'],
        'model_year' => (int)$car['model_year'],
        'variant' => $car['variant'],
        'engine_type' => $car['engine_type'],
        'transmission_type' => $car['transmission_type'],
        'technology' => $car['technology'],
        'mileage' => number_format((float)$car['mileage']).' km',
        'mv_number' => $car['mv_number'],
        'plate_number' => $car['plate_number'],
        'engine_number' => $car['engine_number'],
        'chasis_number' => $car['chasis_number'],
        'price_full' => format_pkr_full($car['price']),
        'price_short' => format_pkr_short($car['price']),
        'down_payment' => format_pkr_full((float)$car['price'] * 0.25),
        'gallery' => $car['gallery']
    )), ENT_QUOTES, 'UTF-8');

    $waMsg = rawurlencode('Assalam-o-Alaikum '.$dealer['name'].', I am interested in the '.(int)$car['model_year'].' '.$car['brand'].' '.$car['model'].' listed at '.format_pkr_full($car['price']).' (Plate: '.$car['plate_number'].').');
    ?>
    <div class="col-lg-4 col-md-6 car-card-col">
        <article class="card car-card h-100 border-0 shadow-sm car-card-item">
            <div class="car-media position-relative overflow-hidden">
                <img src="<?php echo htmlspecialchars($car['gallery']['exterior'], ENT_QUOTES, 'UTF-8'); ?>"
                     class="card-img-top car-main-img"
                     data-exterior="<?php echo htmlspecialchars($car['gallery']['exterior'], ENT_QUOTES, 'UTF-8'); ?>"
                     data-interior="<?php echo htmlspecialchars($car['gallery']['interior'], ENT_QUOTES, 'UTF-8'); ?>"
                     data-side="<?php echo htmlspecialchars($car['gallery']['side'], ENT_QUOTES, 'UTF-8'); ?>"
                     alt="<?php echo htmlspecialchars($car['brand'].' '.$car['model'], ENT_QUOTES, 'UTF-8'); ?>">
                <span class="badge rounded-pill bg-dark bg-opacity-75 position-absolute top-0 start-0 m-3 px-3 py-2">
                    <?php echo htmlspecialchars($car['car_type'], ENT_QUOTES, 'UTF-8'); ?>
                </span>
                <span class="badge rounded-pill badge-amber position-absolute top-0 end-0 m-3 px-3 py-2">
                    <?php echo (int)$car['model_year']; ?>
                </span>
                <?php if(isset($car['match_badge'])): ?>
                    <span class="badge rounded-pill <?php echo htmlspecialchars($car['match_class'], ENT_QUOTES, 'UTF-8'); ?> position-absolute bottom-0 start-0 m-3 px-3 py-2 shadow-sm">
                        <i class="fas fa-bullseye me-1"></i><?php echo htmlspecialchars($car['match_badge'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                <?php endif; ?>
                <div class="angle-switcher position-absolute bottom-0 end-0 m-2 btn-group btn-group-sm" role="group" aria-label="Image Angles">
                    <button type="button" class="btn btn-dark btn-xs angle-btn active" data-angle="exterior">Ext</button>
                    <button type="button" class="btn btn-dark btn-xs angle-btn" data-angle="interior">Int</button>
                    <button type="button" class="btn btn-dark btn-xs angle-btn" data-angle="side">Side</button>
                </div>
            </div>
            <div class="card-body d-flex flex-column p-4">
                <div class="text-uppercase fw-bold small text-amber mb-1"><?php echo htmlspecialchars($car['brand'], ENT_QUOTES, 'UTF-8'); ?></div>
                <h3 class="h5 fw-bold text-navy mb-1"><?php echo htmlspecialchars($car['model'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p class="text-muted small mb-3"><?php echo htmlspecialchars($car['variant'], ENT_QUOTES, 'UTF-8'); ?></p>

                <div class="price-box p-3 rounded-3 mb-3 d-flex justify-content-between align-items-center price-badge">
                    <span class="fw-bolder fs-5 text-navy"><?php echo format_pkr_full($car['price']); ?></span>
                    <span class="fw-semibold small text-amber"><?php echo format_pkr_short($car['price']); ?></span>
                </div>

                <div class="row g-2 mb-4 small text-secondary spec-pills">
                    <div class="col-6 text-truncate"><i class="fas fa-tachometer-alt text-amber me-1"></i><?php echo number_format((float)$car['mileage']); ?> km</div>
                    <div class="col-6 text-truncate"><i class="fas fa-cogs text-amber me-1"></i><?php echo htmlspecialchars($car['transmission_type'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="col-6 text-truncate"><i class="fas fa-gas-pump text-amber me-1"></i><?php echo htmlspecialchars($car['engine_type'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="col-6 text-truncate"><i class="fas fa-id-card text-amber me-1"></i><?php echo htmlspecialchars($car['plate_number'], ENT_QUOTES, 'UTF-8'); ?></div>
                </div>

                <div class="mt-auto d-flex gap-2">
                    <button type="button" class="btn btn-amber flex-grow-1 fw-semibold view-car-btn" data-car="<?php echo $payload; ?>">
                        <i class="fas fa-eye me-1"></i> View Details / Inquire
                    </button>
                    <a href="https://wa.me/<?php echo $dealer['wa']; ?>?text=<?php echo $waMsg; ?>" target="_blank" rel="noopener" class="btn btn-outline-success" title="WhatsApp Inquiry">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </article>
    </div>
    <?php
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoHub Pakistan — Car Purchasing, Smart PKR Search &amp; Manufacturing</title>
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
            --crimson: #DC2626;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--surface);
            color: var(--navy);
            overflow-x: hidden;
        }
        h1, h2, h3, h4, .brand-font {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }
        section[id] { scroll-margin-top: 86px; }
        .bg-navy { background-color: var(--navy) !important; }
        .text-navy { color: var(--navy) !important; }
        .text-amber { color: var(--amber) !important; }
        .text-amber-bright { color: var(--amber-bright) !important; }
        .badge-amber { background-color: var(--amber); color: var(--navy); font-weight: 700; }

        .btn-amber {
            background: linear-gradient(135deg, var(--amber), var(--amber-bright));
            color: var(--navy);
            border: none;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-amber:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(217, 119, 6, 0.32);
            color: var(--navy);
        }
        .btn-navy {
            background-color: var(--navy);
            color: #FFFFFF;
            border: none;
        }
        .btn-navy:hover {
            background-color: var(--slate);
            color: #FFFFFF;
        }

        .top-contact-bar {
            background-color: #090E1A;
            color: #CBD5E1;
            font-size: 0.82rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .top-contact-bar a {
            color: #E2E8F0;
            text-decoration: none;
            transition: color 0.2s;
        }
        .top-contact-bar a:hover {
            color: var(--amber-bright);
        }

        .site-navbar {
            background: rgba(15, 23, 42, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .logo-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--amber), var(--amber-bright));
            color: var(--navy);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .hero-section {
            background: radial-gradient(circle at 76% 32%, rgba(217, 119, 6, 0.2), transparent 46%),
                        linear-gradient(140deg, #0F172A 0%, #1E293B 65%, #0F172A 100%);
            color: #FFFFFF;
            padding: 58px 0 92px;
            position: relative;
        }
        .hero-car-stage {
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 28px 60px rgba(0, 0, 0, 0.45);
            background: radial-gradient(circle at 50% 45%, #1E293B 0%, #0B1220 75%);
            will-change: transform, opacity;
        }
        .hero-car-wrap {
            position: relative;
            width: 100%;
            height: 365px;
            overflow: hidden;
            background: radial-gradient(circle at 50% 54%, rgba(226, 232, 240, 0.16) 0%, #11192B 72%, #090E1A 100%);
        }
        .hero-car-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform 0.6s ease;
        }
        .hero-car-stage:hover .hero-car-img {
            transform: scale(1.04);
        }
        .hero-caption-glass {
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(8px);
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }
        .metric-card {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
        }

        .search-dock {
            margin-top: -54px;
            position: relative;
            z-index: 30;
        }
        .search-panel {
            border-radius: 18px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.14);
        }
        .quick-budget-btn {
            font-size: 0.78rem;
            padding: 4px 11px;
            border-radius: 999px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: var(--slate);
            transition: all 0.2s;
        }
        .quick-budget-btn:hover {
            border-color: var(--amber);
            background: #FEF3C7;
            color: #92400E;
        }

        .car-card {
            border-radius: 16px !important;
            transition: transform 0.28s ease, box-shadow 0.28s ease;
            overflow: hidden;
        }
        .car-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 42px rgba(15, 23, 42, 0.13) !important;
        }
        .car-media {
            height: 220px;
            background: #E2E8F0;
        }
        .car-main-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.45s ease;
        }
        .car-card:hover .car-main-img {
            transform: scale(1.05);
        }
        .angle-switcher .btn-xs {
            padding: 3px 8px;
            font-size: 0.72rem;
            font-weight: 600;
            opacity: 0.88;
        }
        .angle-switcher .btn-xs.active {
            background-color: var(--amber) !important;
            border-color: var(--amber) !important;
            color: var(--navy) !important;
            opacity: 1;
        }
        .price-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
        }

        .manufacturing-band {
            background: var(--navy);
            color: #FFFFFF;
        }
        .track-road {
            background: linear-gradient(90deg, rgba(30, 41, 59, 0.9), rgba(15, 23, 42, 0.96));
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            position: relative;
            overflow: hidden;
        }
        .road-stripes {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 18px;
            height: 2px;
            background: repeating-linear-gradient(90deg, rgba(245, 158, 11, 0.65) 0 28px, transparent 28px 56px);
        }
        .motion-car-icon {
            width: 62px;
            height: 62px;
            border-radius: 14px;
            background: rgba(245, 158, 11, 0.18);
            border: 1px solid rgba(245, 158, 11, 0.4);
            color: var(--amber-bright);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
            flex-shrink: 0;
        }

        .modal-thumb {
            height: 64px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            opacity: 0.75;
            transition: all 0.2s;
        }
        .modal-thumb.active, .modal-thumb:hover {
            border-color: var(--amber);
            opacity: 1;
        }

        @media (max-width: 767px) {
            .stage-3d-wrap {
                height: 265px;
            }
            .search-dock {
                margin-top: -28px;
            }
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
            <div>
                <i class="fas fa-map-marker-alt text-amber-bright me-1"></i><?php echo htmlspecialchars($dealer['location'], ENT_QUOTES, 'UTF-8'); ?>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top site-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bolder fs-4 brand-font" href="index.php">
                <span class="logo-badge"><i class="fas fa-car-side"></i></span>
                <span>Auto<span class="text-amber-bright">Hub</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="#inventory">Inventory</a></li>
                    <li class="nav-item"><a class="nav-link" href="#manufacturing">Manufacturing</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact Dealer</a></li>
                    <li class="nav-item"><a class="nav-link" href="car_maintenance_portal.php">Maintenance Portal</a></li>
                    <li class="nav-item"><a class="nav-link" href="adms/index.php">Dealer ADMS</a></li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="car_maintenance_portal.php" class="btn btn-outline-light btn-sm px-3"><i class="fas fa-wrench me-1"></i> Service</a>
                    <a href="adms/index.php" class="btn btn-amber btn-sm px-3"><i class="fas fa-sign-in-alt me-1"></i> Admin Portal</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="badge rounded-pill px-3 py-2 mb-3 hero-animate" style="background:rgba(245,158,11,0.16); color:#F59E0B; border:1px solid rgba(245,158,11,0.35);">
                        <i class="fas fa-shield-alt me-1"></i> VERIFIED DEALERSHIP · LAHORE, PAKISTAN
                    </span>
                    <h1 class="display-5 fw-bolder mb-3 hero-animate">
                        Find Your Ideal Car in <span class="text-amber-bright">PKR</span> With Smart Budget Matching.
                    </h1>
                    <p class="lead text-light opacity-75 mb-4 hero-animate">
                        Enter your target PKR price to discover exact matches and related cars within your budget range, complete with multi-angle galleries and instant WhatsApp dealer support.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4 hero-animate">
                        <a href="#inventory" class="btn btn-amber btn-lg px-4"><i class="fas fa-car me-2"></i>Browse Inventory</a>
                        <a href="https://wa.me/<?php echo $dealer['wa']; ?>" target="_blank" rel="noopener" class="btn btn-outline-light btn-lg px-4"><i class="fab fa-whatsapp me-2"></i>Chat With Dealer</a>
                    </div>
                    <div class="row g-2 hero-animate" style="max-width:480px;">
                        <div class="col-4">
                            <div class="metric-card p-3">
                                <strong class="d-block fs-4 text-amber-bright brand-font"><?php echo $stats['available']; ?>+</strong>
                                <span class="small text-secondary">Ready Stock</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="metric-card p-3">
                                <strong class="d-block fs-4 text-amber-bright brand-font"><?php echo $stats['brands']; ?></strong>
                                <span class="small text-secondary">Brands</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="metric-card p-3">
                                <strong class="d-block fs-4 text-amber-bright brand-font"><?php echo $stats['sold']; ?>+</strong>
                                <span class="small text-secondary">Delivered</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-car-stage position-relative" id="heroCarStage">
                        <div class="hero-car-wrap">
                            <img src="assets/images/hero-car.jpg" alt="Black Studio Performance Sedan Showcase" class="hero-car-img" id="heroShowcaseImg">
                            <div class="position-absolute top-0 start-0 p-3">
                                <span class="badge rounded-pill bg-dark bg-opacity-75 border border-secondary border-opacity-50 px-3 py-2">
                                    <i class="fas fa-car-side text-amber-bright me-1"></i> Executive Black Edition · Live Stock
                                </span>
                            </div>
                        </div>
                        <div class="hero-caption-glass p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <strong class="d-block text-white small">Black Performance Sedan · Lahore Showroom</strong>
                                <small class="text-secondary">Managed by <?php echo htmlspecialchars($dealer['name'], ENT_QUOTES, 'UTF-8'); ?> · Verified Inspection</small>
                            </div>
                            <a href="#inventory" class="btn btn-amber btn-sm rounded-pill px-3">View PKR Stock</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container search-dock">
        <div class="card search-panel bg-white p-3 p-md-4">
            <form method="GET" action="index.php#inventory" id="smartSearchForm">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-3 col-md-6">
                        <label for="target_price" class="form-label small fw-bold text-uppercase text-muted mb-1">Target Budget (PKR)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold">PKR</span>
                            <input type="text" id="target_price" name="target_price" class="form-control" placeholder="e.g. 7500000 or 75 Lac" value="<?php echo htmlspecialchars($filterPriceRaw, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label for="brand" class="form-label small fw-bold text-uppercase text-muted mb-1">Brand</label>
                        <select id="brand" name="brand" class="form-select">
                            <option value="">All Brands</option>
                            <?php foreach($brands as $b): ?>
                                <option value="<?php echo htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo strcasecmp($filterBrand, $b['name']) === 0 ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label for="type" class="form-label small fw-bold text-uppercase text-muted mb-1">Body Type</label>
                        <select id="type" name="type" class="form-select">
                            <option value="">All Types</option>
                            <?php foreach($carTypes as $ct): ?>
                                <option value="<?php echo htmlspecialchars($ct['name'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo strcasecmp($filterType, $ct['name']) === 0 ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($ct['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label for="transmission" class="form-label small fw-bold text-uppercase text-muted mb-1">Transmission</label>
                        <select id="transmission" name="transmission" class="form-select">
                            <option value="">Any</option>
                            <option value="Automatic" <?php echo stripos($filterTrans, 'Automatic') !== false ? 'selected' : ''; ?>>Automatic / CVT</option>
                            <option value="Manual" <?php echo stripos($filterTrans, 'Manual') !== false ? 'selected' : ''; ?>>Manual</option>
                            <option value="Direct" <?php echo stripos($filterTrans, 'Direct') !== false ? 'selected' : ''; ?>>Electric Drive</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-4">
                        <label for="q" class="form-label small fw-bold text-uppercase text-muted mb-1">Model / Keyword</label>
                        <div class="d-flex gap-2">
                            <input type="text" id="q" name="q" class="form-control" placeholder="Corolla, Civic, SUV" value="<?php echo htmlspecialchars($filterQuery, ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" class="btn btn-amber px-3 flex-shrink-0"><i class="fas fa-search me-1"></i>Find</button>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-2 border-top">
                    <span class="small text-muted fw-semibold">Quick Budgets:</span>
                    <button type="button" class="quick-budget-btn" data-budget="4000000">40 Lac</button>
                    <button type="button" class="quick-budget-btn" data-budget="7500000">75 Lac</button>
                    <button type="button" class="quick-budget-btn" data-budget="9500000">95 Lac</button>
                    <button type="button" class="quick-budget-btn" data-budget="14500000">1.45 Crore</button>
                    <?php if($hasActiveFilter): ?>
                        <a href="index.php#inventory" class="ms-auto btn btn-sm btn-outline-danger"><i class="fas fa-times me-1"></i>Reset Filters</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <section class="py-5 mt-3 car-grid-section" id="inventory">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <h2 class="fw-bolder mb-1">
                        <?php echo $targetPrice > 0 ? 'Best Matches Near '.format_pkr_full($targetPrice) : 'Live Showroom Inventory'; ?>
                    </h2>
                    <p class="text-muted mb-0">
                        <?php if($targetPrice > 0): ?>
                            Showing closest matches to your target budget (<?php echo format_pkr_short($targetPrice); ?>) and related vehicles within &plusmn;25%.
                        <?php else: ?>
                            Real-time available units from <code>adms_db</code> with multi-angle showroom galleries.
                        <?php endif; ?>
                    </p>
                </div>
                <a href="adms/index.php" class="btn btn-navy"><i class="fas fa-cog me-1"></i>Manage in ADMS</a>
            </div>

            <div class="row g-4" id="bestMatchesGrid">
                <?php if(count($bestMatches) > 0): ?>
                    <?php foreach($bestMatches as $car): ?>
                        <?php render_vehicle_card($car, $dealer); ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm text-center p-5">
                            <i class="fas fa-search fa-2x text-amber mb-3"></i>
                            <h3 class="h5 fw-bold">No exact matches found</h3>
                            <p class="text-muted">Adjust your target PKR price or reset the filters to view all available vehicles.</p>
                            <div><a href="index.php#inventory" class="btn btn-amber">Show All Vehicles</a></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if($targetPrice > 0 && count($relatedMatches) > 0): ?>
                <div class="mt-5 pt-4 border-top">
                    <div class="mb-4">
                        <h3 class="fw-bolder mb-1"><i class="fas fa-sliders-h text-amber me-2"></i>Related Cars in Budget Range</h3>
                        <p class="text-muted mb-0">Vehicles within &plusmn;25% of <?php echo format_pkr_full($targetPrice); ?>, sorted by closest price difference.</p>
                    </div>
                    <div class="row g-4">
                        <?php foreach($relatedMatches as $relCar): ?>
                            <?php render_vehicle_card($relCar, $dealer); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="manufacturing-band py-5" id="manufacturing">
        <div class="container py-3">
            <div class="mb-4">
                <h2 class="fw-bolder">Manufacturing &amp; Quality Inspection Pipeline</h2>
                <p class="text-light opacity-75 mb-0">Every car undergoes serialized chassis validation, engine telemetry, and showroom inspection in Lahore.</p>
            </div>
            <div class="track-road p-4 mb-4">
                <div class="d-flex align-items-center gap-3 position-relative" id="scrollMotionCar" style="z-index:2;">
                    <div class="motion-car-icon"><i class="fas fa-car-side"></i></div>
                    <div>
                        <strong class="d-block fs-5">Assembly-to-Showroom Motion Track</strong>
                        <span class="small text-secondary">140-point chassis, powertrain, and MV documentation check before PKR listing.</span>
                    </div>
                </div>
                <div class="road-stripes"></div>
            </div>
            <div class="row g-3">
                <div class="col-lg-3 col-md-6">
                    <div class="p-4 rounded-4 h-100" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);">
                        <div class="small fw-bold text-amber-bright text-uppercase mb-2">Stage 01</div>
                        <h3 class="h6 fw-bold">Chassis Serialization</h3>
                        <p class="small text-light opacity-75 mb-0">Verified frame and MV file tracking inside ADMS model registry.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="p-4 rounded-4 h-100" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);">
                        <div class="small fw-bold text-amber-bright text-uppercase mb-2">Stage 02</div>
                        <h3 class="h6 fw-bold">Powertrain Calibration</h3>
                        <p class="small text-light opacity-75 mb-0">Engine CC, turbo/hybrid battery health, and transmission diagnostics.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="p-4 rounded-4 h-100" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);">
                        <div class="small fw-bold text-amber-bright text-uppercase mb-2">Stage 03</div>
                        <h3 class="h6 fw-bold">Road &amp; Safety Audit</h3>
                        <p class="small text-light opacity-75 mb-0">Brake, suspension, and mileage verification prior to showroom release.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="p-4 rounded-4 h-100" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);">
                        <div class="small fw-bold text-amber-bright text-uppercase mb-2">Stage 04</div>
                        <h3 class="h6 fw-bold">Instant PKR Delivery</h3>
                        <p class="small text-light opacity-75 mb-0">Printable ADMS sales receipts and after-sales workshop booking support.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white border-top" id="contact">
        <div class="container py-2">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <span class="badge badge-amber rounded-pill px-3 py-2 mb-3">Direct Dealership &amp; Developer Desk</span>
                    <h2 class="fw-bolder mb-2">Connect With <?php echo htmlspecialchars($dealer['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p class="text-muted mb-4">Have questions about vehicle pricing in PKR, test drives in Lahore, or custom manufacturing specs? Reach out directly via phone, WhatsApp, or email.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="tel:<?php echo $dealer['phone']; ?>" class="btn btn-navy"><i class="fas fa-phone-alt me-2"></i>Call <?php echo $dealer['phone']; ?></a>
                        <a href="https://wa.me/<?php echo $dealer['wa']; ?>" target="_blank" rel="noopener" class="btn btn-success"><i class="fab fa-whatsapp me-2"></i>WhatsApp Inquiry</a>
                        <a href="mailto:<?php echo $dealer['email']; ?>" class="btn btn-outline-dark"><i class="fas fa-envelope me-2"></i>Email</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm p-4 bg-light rounded-4">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="p-3 bg-white rounded-3 border h-100">
                                    <div class="small text-muted fw-semibold">Owner / Lead Dealer</div>
                                    <div class="fw-bold text-navy mt-1"><?php echo htmlspecialchars($dealer['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 bg-white rounded-3 border h-100">
                                    <div class="small text-muted fw-semibold">Showroom Location</div>
                                    <div class="fw-bold text-navy mt-1"><?php echo htmlspecialchars($dealer['location'], ENT_QUOTES, 'UTF-8'); ?></div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 bg-white rounded-3 border h-100">
                                    <div class="small text-muted fw-semibold">Phone / WhatsApp</div>
                                    <a href="tel:<?php echo $dealer['phone']; ?>" class="fw-bold text-amber d-block mt-1 text-decoration-none"><?php echo $dealer['phone']; ?></a>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 bg-white rounded-3 border h-100">
                                    <div class="small text-muted fw-semibold">Email Address</div>
                                    <a href="mailto:<?php echo $dealer['email']; ?>" class="fw-bold text-navy d-block mt-1 text-decoration-none text-break"><?php echo $dealer['email']; ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-navy text-light pt-5 pb-4">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-4">
                    <a class="navbar-brand d-flex align-items-center gap-2 fw-bolder fs-4 brand-font text-white mb-2" href="index.php">
                        <span class="logo-badge"><i class="fas fa-car-side"></i></span>
                        <span>Auto<span class="text-amber-bright">Hub</span></span>
                    </a>
                    <p class="small text-secondary mb-0">Car purchasing, manufacturing lifecycle tracking, and certified maintenance portal tailored for Pakistan in PKR.</p>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h6 class="fw-bold text-white mb-3">Quick Links</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="#inventory" class="text-secondary text-decoration-none">PKR Inventory</a></li>
                        <li><a href="#manufacturing" class="text-secondary text-decoration-none">Manufacturing</a></li>
                        <li><a href="car_maintenance_portal.php" class="text-secondary text-decoration-none">Maintenance Portal</a></li>
                        <li><a href="adms/index.php" class="text-secondary text-decoration-none">ADMS Console</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h6 class="fw-bold text-white mb-3">Workshop Services</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="car_maintenance_portal.php#inquiry" class="text-secondary text-decoration-none">Book Maintenance</a></li>
                        <li><a href="car_maintenance_portal.php#check-status" class="text-secondary text-decoration-none">Check Service Status</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h6 class="fw-bold text-white mb-3">Contact Details</h6>
                    <ul class="list-unstyled small d-grid gap-2 text-secondary">
                        <li><i class="fas fa-user text-amber-bright me-2"></i><?php echo htmlspecialchars($dealer['name'], ENT_QUOTES, 'UTF-8'); ?></li>
                        <li><i class="fas fa-phone text-amber-bright me-2"></i><a href="tel:<?php echo $dealer['phone']; ?>" class="text-secondary text-decoration-none"><?php echo $dealer['phone']; ?></a></li>
                        <li><i class="fas fa-envelope text-amber-bright me-2"></i><a href="mailto:<?php echo $dealer['email']; ?>" class="text-secondary text-decoration-none"><?php echo $dealer['email']; ?></a></li>
                        <li><i class="fas fa-map-marker-alt text-amber-bright me-2"></i><?php echo htmlspecialchars($dealer['location'], ENT_QUOTES, 'UTF-8'); ?></li>
                    </ul>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 small text-secondary">
                <span>&copy; <?php echo date('Y'); ?> AutoHub Pakistan — <?php echo htmlspecialchars($dealer['name'], ENT_QUOTES, 'UTF-8'); ?>.</span>
                <span>All prices displayed in PKR.</span>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="carDetailModal" tabindex="-1" aria-labelledby="modalCarTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                <div class="modal-header bg-navy text-white border-0">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalCarTitle">Vehicle Specifications</h5>
                        <small class="text-secondary" id="modalSubtitle"></small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="modalAnimatedBody">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <img id="modalMainImg" src="assets/images/toyota-corolla.jpg" alt="Vehicle View" class="w-100 rounded-3 border" style="height:240px; object-fit:cover;">
                            <div class="row g-2 mt-2">
                                <div class="col-4"><img id="thumbExterior" class="modal-thumb active" src="assets/images/toyota-corolla.jpg" alt="Exterior"></div>
                                <div class="col-4"><img id="thumbInterior" class="modal-thumb" src="assets/images/interior-sedan.jpg" alt="Interior"></div>
                                <div class="col-4"><img id="thumbSide" class="modal-thumb" src="assets/images/side-sedan.jpg" alt="Side Profile"></div>
                            </div>
                            <div class="p-3 rounded-3 bg-light border mt-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bolder fs-4 text-navy" id="modalPriceFull">PKR 0</span>
                                    <span class="badge badge-amber px-2 py-1" id="modalPriceShort">Rs. 0</span>
                                </div>
                                <div class="small text-muted mt-1">Est. 25% Down Payment: <strong id="modalDownPayment">PKR 0</strong></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless border-bottom small mb-3">
                                <tr><th class="text-muted">Body Type</th><td class="fw-semibold" id="modalType"></td></tr>
                                <tr><th class="text-muted">Model Year</th><td class="fw-semibold" id="modalYear"></td></tr>
                                <tr><th class="text-muted">Variant</th><td class="fw-semibold" id="modalVariant"></td></tr>
                                <tr><th class="text-muted">Engine</th><td class="fw-semibold" id="modalEngine"></td></tr>
                                <tr><th class="text-muted">Transmission</th><td class="fw-semibold" id="modalTransmission"></td></tr>
                                <tr><th class="text-muted">Mileage</th><td class="fw-semibold" id="modalMileage"></td></tr>
                                <tr><th class="text-muted">Plate / MV #</th><td class="fw-semibold" id="modalPlateMv"></td></tr>
                                <tr><th class="text-muted">Engine / Chassis</th><td class="fw-semibold" id="modalSerials"></td></tr>
                            </table>
                            <p class="small text-muted mb-3" id="modalTechnology"></p>
                            <div class="p-3 rounded-3 bg-light border mb-3 small">
                                <div class="fw-bold text-navy mb-1">Inquire With <?php echo htmlspecialchars($dealer['name'], ENT_QUOTES, 'UTF-8'); ?> (<?php echo htmlspecialchars($dealer['location'], ENT_QUOTES, 'UTF-8'); ?>)</div>
                                <div class="text-muted"><?php echo $dealer['phone']; ?> · <?php echo $dealer['email']; ?></div>
                            </div>
                            <div class="d-grid gap-2">
                                <div class="d-flex gap-2">
                                    <a id="modalCallLink" href="tel:<?php echo $dealer['phone']; ?>" class="btn btn-navy flex-fill"><i class="fas fa-phone-alt me-1"></i> Call Dealer</a>
                                    <a id="modalWaLink" href="https://wa.me/<?php echo $dealer['wa']; ?>" target="_blank" rel="noopener" class="btn btn-success flex-fill"><i class="fab fa-whatsapp me-1"></i> WhatsApp</a>
                                </div>
                                <a href="car_maintenance_portal.php#inquiry" class="btn btn-amber"><i class="fas fa-wrench me-1"></i> Book Pre-Purchase Inspection</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/motion@latest/dist/motion.js"></script>
    <script>
        (function() {
            document.querySelectorAll('.quick-budget-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var input = document.getElementById('target_price');
                    if (input) {
                        input.value = this.getAttribute('data-budget');
                        document.getElementById('smartSearchForm').submit();
                    }
                });
            });

            document.querySelectorAll('.car-card').forEach(function(card) {
                var img = card.querySelector('.car-main-img');
                var buttons = card.querySelectorAll('.angle-btn');
                buttons.forEach(function(btn) {
                    btn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        var angle = this.getAttribute('data-angle');
                        var nextSrc = img.getAttribute('data-' + angle);
                        if (nextSrc) {
                            img.src = nextSrc;
                            if (window.Motion) {
                                window.Motion.animate(img, { opacity: [0.6, 1], scale: [1.03, 1] }, { duration: 0.28 });
                            }
                        }
                        buttons.forEach(function(b) { b.classList.remove('active'); });
                        this.classList.add('active');
                    });
                });
            });

            var modalEl = document.getElementById('carDetailModal');
            var modalInstance = modalEl ? new bootstrap.Modal(modalEl) : null;
            var mainImg = document.getElementById('modalMainImg');
            var thumbs = [
                document.getElementById('thumbExterior'),
                document.getElementById('thumbInterior'),
                document.getElementById('thumbSide')
            ];

            thumbs.forEach(function(t) {
                if (t) {
                    t.addEventListener('click', function() {
                        mainImg.src = this.src;
                        thumbs.forEach(function(x) { x.classList.remove('active'); });
                        this.classList.add('active');
                    });
                }
            });

            document.querySelectorAll('.view-car-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var car = JSON.parse(this.getAttribute('data-car'));
                    document.getElementById('modalCarTitle').textContent = car.brand + ' ' + car.model;
                    document.getElementById('modalSubtitle').textContent = car.model_year + ' · ' + car.variant;
                    mainImg.src = car.gallery.exterior;
                    thumbs[0].src = car.gallery.exterior;
                    thumbs[1].src = car.gallery.interior;
                    thumbs[2].src = car.gallery.side;
                    thumbs.forEach(function(x) { x.classList.remove('active'); });
                    thumbs[0].classList.add('active');

                    document.getElementById('modalPriceFull').textContent = car.price_full;
                    document.getElementById('modalPriceShort').textContent = car.price_short;
                    document.getElementById('modalDownPayment').textContent = car.down_payment;
                    document.getElementById('modalType').textContent = car.car_type;
                    document.getElementById('modalYear').textContent = car.model_year;
                    document.getElementById('modalVariant').textContent = car.variant;
                    document.getElementById('modalEngine').textContent = car.engine_type;
                    document.getElementById('modalTransmission').textContent = car.transmission_type;
                    document.getElementById('modalMileage').textContent = car.mileage;
                    document.getElementById('modalPlateMv').textContent = car.plate_number + ' / ' + car.mv_number;
                    document.getElementById('modalSerials').textContent = car.engine_number + ' / ' + car.chasis_number;
                    document.getElementById('modalTechnology').textContent = 'Features: ' + car.technology;

                    var msg = encodeURIComponent('Assalam-o-Alaikum <?php echo $dealer['name']; ?>, I would like details for the ' + car.model_year + ' ' + car.brand + ' ' + car.model + ' priced at ' + car.price_full + '.');
                    document.getElementById('modalWaLink').href = 'https://wa.me/<?php echo $dealer['wa']; ?>?text=' + msg;

                    if (modalInstance) {
                        modalInstance.show();
                    }
                });
            });

            if (modalEl) {
                modalEl.addEventListener('shown.bs.modal', function() {
                    if (window.Motion) {
                        window.Motion.animate('#modalAnimatedBody', { opacity: [0, 1], y: [14, 0] }, { duration: 0.32 });
                    }
                });
            }

            if (window.Motion) {
                var M = window.Motion;
                M.animate('#heroCarStage', { opacity: [0, 1], x: [70, 0] }, { duration: 0.85, ease: [0.22, 1, 0.36, 1] });
                M.animate('.hero-animate', { opacity: [0, 1], y: [18, 0] }, { duration: 0.6, delay: M.stagger(0.08) });

                if (window.innerWidth >= 768) {
                    M.scroll(
                        M.animate('#scrollMotionCar', { x: [0, 64] }),
                        { target: document.querySelector('#manufacturing') }
                    );
                }

                M.inView('.car-grid-section', function() {
                    var cards = document.querySelectorAll('.car-card-item');
                    if (cards.length) {
                        M.animate(cards, { opacity: [0, 1], y: [24, 0], scale: [0.97, 1] }, { duration: 0.48, delay: M.stagger(0.06) });
                    }
                    var badges = document.querySelectorAll('.price-badge');
                    if (badges.length) {
                        M.animate(badges, { opacity: [0.5, 1], scale: [0.96, 1] }, { duration: 0.38, delay: M.stagger(0.05) });
                    }
                });
            }
        })();
    </script>
</body>
</html>
