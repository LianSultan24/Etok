<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_end_clean();
    http_response_code(200);
    exit;
}

function respond($success, $message = '', $data = null) {
    ob_end_clean();
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'admin_system_db');
if ($conn->connect_error) respond(false, 'DB connect failed: ' . $conn->connect_error);

$raw  = file_get_contents('php://input');
$body = json_decode($raw, true);
if (empty($body)) $body = $_POST;

$customerId = isset($body['customer_id'])      ? (int)$body['customer_id']  : 0;
$currentPw  = isset($body['current_password']) ? $body['current_password']  : '';
$newPw      = isset($body['new_password'])     ? $body['new_password']      : '';

if (!$customerId)
    respond(false, 'customer_id missing. Keys: ' . implode(', ', array_keys($body ?? [])));
if (!$currentPw || !$newPw)
    respond(false, 'current_password and new_password are required.');
if (strlen($newPw) < 8)                     respond(false, 'Password must be at least 8 characters.');
if (!preg_match('/[A-Z]/', $newPw))         respond(false, 'Must include an uppercase letter.');
if (!preg_match('/[a-z]/', $newPw))         respond(false, 'Must include a lowercase letter.');
if (!preg_match('/[0-9]/', $newPw))         respond(false, 'Must include a number.');
if (!preg_match('/[^A-Za-z0-9]/', $newPw)) respond(false, 'Must include a special character.');

$stmt = $conn->prepare("SELECT Password FROM customer_tb WHERE Customer_ID = ?");
if (!$stmt) respond(false, 'Prepare error: ' . $conn->error);
$stmt->bind_param('i', $customerId);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) respond(false, 'Customer not found. ID: ' . $customerId);

$storedPw = $row['Password'];
$isHashed = strlen($storedPw) >= 60 && strpos($storedPw, '$2') === 0;

if ($isHashed) {
    if (!password_verify($currentPw, $storedPw)) respond(false, 'Incorrect current password.');
    if (password_verify($newPw, $storedPw))       respond(false, 'New password must differ from current.');
} else {
    if ($currentPw !== $storedPw) respond(false, 'Incorrect current password.');
    if ($newPw === $storedPw)     respond(false, 'New password must differ from current.');
}

$hashed = password_hash($newPw, PASSWORD_DEFAULT);
$stmt   = $conn->prepare("UPDATE customer_tb SET Password = ? WHERE Customer_ID = ?");
if (!$stmt) respond(false, 'Prepare error: ' . $conn->error);
$stmt->bind_param('si', $hashed, $customerId);

if ($stmt->execute()) {
    $stmt->close(); $conn->close();
    respond(true, 'Password updated successfully.');
} else {
    respond(false, 'Execute error: ' . $stmt->error);
}