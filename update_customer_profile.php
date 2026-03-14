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

$customerId = isset($body['customer_id'])    ? (int)$body['customer_id']     : 0;
$firstName  = isset($body['first_name'])     ? trim($body['first_name'])     : '';
$lastName   = isset($body['last_name'])      ? trim($body['last_name'])      : '';
$email      = isset($body['email'])          ? trim($body['email'])          : '';
$contact    = isset($body['contact_number']) ? trim($body['contact_number']) : '';

if (!$customerId)
    respond(false, 'customer_id missing. Keys: ' . implode(', ', array_keys($body ?? [])));

if (!$firstName || !$lastName || !$email || !$contact)
    respond(false, 'All fields required. fn=' . $firstName . ' ln=' . $lastName . ' em=' . $email . ' ct=' . $contact);

if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    respond(false, 'Invalid email address.');

if (!preg_match('/^\d{10,13}$/', $contact))
    respond(false, 'Contact must be 10-13 digits. Got: ' . $contact);

// Check email duplicate
$stmt = $conn->prepare("SELECT Customer_ID FROM customer_tb WHERE Email = ? AND Customer_ID != ?");
if (!$stmt) respond(false, 'Prepare error (email check): ' . $conn->error);
$stmt->bind_param('si', $email, $customerId);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->close();
    respond(false, 'Email already in use by another account.');
}
$stmt->close();

// Update profile
$stmt = $conn->prepare(
    "UPDATE customer_tb SET First_name=?, Last_name=?, Email=?, Contact_number=? WHERE Customer_ID=?"
);
if (!$stmt) respond(false, 'Prepare error (update): ' . $conn->error);
$stmt->bind_param('ssssi', $firstName, $lastName, $email, $contact, $customerId);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    respond(true, 'Profile updated successfully.', [
        'first_name'     => $firstName,
        'last_name'      => $lastName,
        'email'          => $email,
        'contact_number' => $contact,
    ]);
} else {
    respond(false, 'Execute error: ' . $stmt->error);
}