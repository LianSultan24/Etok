<?php
// Database configuration
// Database configuration
define('DB_HOST', 'sql312.infinityfree.com');
define('DB_USER', 'if0_41389540');
define('DB_PASS', 'DJKQeHAX0AxD');        // imong vPanel password
define('DB_NAME', 'if0_41389540_etokdb');
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'arlenepantallano5@gmail.com');
define('SMTP_PASS', 'wbapsvjvvoigtxip');  // Gmail App Password
define('SMTP_PORT', 587);
define('SMTP_FROM', 'arlenepantallano5@gmail.com');

// Create connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die(json_encode([
            'success' => false,
            'message' => 'Connection failed: ' . $conn->connect_error
        ]));
    }
    
    return $conn;
}

// Set JSON header
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

function jsonResponse($success, $data = null, $message = '') {
    while (ob_get_level()) ob_end_clean(); // <-- add this line
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'data'    => $data,
        'message' => $message
    ]);
    exit;
}