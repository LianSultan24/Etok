<?php
// ══════════════════════════════════════════════════
//  debug_test.php
//  I-upload ni sa imong server (same folder as PHP files)
//  Then i-GET: http://192.168.1.6/etok2/debug_test.php
//  DELETE this file after debugging!
// ══════════════════════════════════════════════════

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

$result = [];

// 1. PHP version
$result['php_version'] = phpversion();

// 2. str_starts_with exists? (PHP 8+ only)
$result['str_starts_with_exists'] = function_exists('str_starts_with');

// 3. DB connection test
$conn = @new mysqli('localhost', 'root', '', 'admin_system_db');
if ($conn->connect_error) {
    $result['db'] = 'FAILED: ' . $conn->connect_error;
} else {
    $result['db'] = 'OK';

    // 4. Check if customers table exists
    $r = $conn->query("SHOW TABLES LIKE 'customers'");
    $result['table_customers_exists'] = ($r && $r->num_rows > 0) ? 'YES' : 'NO';

    // 5. Check actual column names in customers table
    $cols = [];
    $r2 = $conn->query("DESCRIBE customers");
    if ($r2) {
        while ($row = $r2->fetch_assoc()) {
            $cols[] = $row['Field'];
        }
    }
    $result['customers_columns'] = $cols;

    $conn->close();
}

echo json_encode($result, JSON_PRETTY_PRINT);