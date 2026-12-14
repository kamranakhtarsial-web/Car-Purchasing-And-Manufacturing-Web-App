<?php
$host = getenv('MYSQLHOST');
if (!$host) {
    fwrite(STDERR, "[init_db] MYSQLHOST not set; skipping automatic SQL import.\n");
    exit(0);
}
$port = (int)(getenv('MYSQLPORT') ?: 3306);
$user = getenv('MYSQLUSER') ?: 'root';
$pass = getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : '';

$conn = null;
for ($i = 0; $i < 15; $i++) {
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @new mysqli($host, $user, $pass, '', $port);
    if ($conn && !$conn->connect_error) {
        break;
    }
    fwrite(STDERR, "[init_db] Waiting for MySQL at {$host}:{$port}...\n");
    sleep(2);
}

if (!$conn || $conn->connect_error) {
    fwrite(STDERR, "[init_db] Could not connect to MySQL: " . ($conn ? $conn->connect_error : 'unknown') . "\n");
    exit(0);
}
$conn->set_charset('utf8mb4');

function run_sql_dump(mysqli $conn, string $path): void {
    if (!is_file($path)) {
        fwrite(STDERR, "[init_db] SQL file not found: {$path}\n");
        return;
    }
    $sql = file_get_contents($path);
    if ($sql === false || trim($sql) === '') {
        return;
    }
    if (!$conn->multi_query($sql)) {
        fwrite(STDERR, "[init_db] Error importing {$path}: {$conn->error}\n");
        return;
    }
    do {
        if ($res = $conn->store_result()) {
            $res->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    if ($conn->errno) {
        fwrite(STDERR, "[init_db] Warning after {$path}: {$conn->error}\n");
    } else {
        echo "[init_db] Imported {$path}\n";
    }
}

$checkAdms = $conn->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'adms_db' AND table_name = 'brand_list' LIMIT 1");
if (!$checkAdms || $checkAdms->num_rows === 0) {
    run_sql_dump($conn, '/var/www/html/adms/database/adms_db.sql');
} else {
    echo "[init_db] adms_db already initialized.\n";
}

$checkMaint = $conn->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'car_maintenance' AND table_name = 'inquiries' LIMIT 1");
if (!$checkMaint || $checkMaint->num_rows === 0) {
    run_sql_dump($conn, '/var/www/html/car_maintenance.sql');
} else {
    echo "[init_db] car_maintenance already initialized.\n";
}

$conn->close();
