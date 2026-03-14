<?php

require_once 'config.php';
session_start();

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    jsonResponse(false, null, 'Only POST method is allowed');
}

$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (empty($data['email']) || empty($data['password'])) {
    jsonResponse(false, null, 'Email and password are required');
}

$conn = getDBConnection();

$email = $conn->real_escape_string(trim(strtolower($data['email'])));
$password = $data['password'];

// Fetch customer from database
$sql = "SELECT 
            Customer_ID,
            First_name,
            Last_name,
            Email,
            Contact_number,
            Password,
            Created_at
        FROM customer_tb 
        WHERE Email = '$email'";

$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    jsonResponse(false, null, 'Invalid email or password');
}

$customer = $result->fetch_assoc();

// Verify password
if (!password_verify($password, $customer['Password'])) {
    jsonResponse(false, null, 'Invalid email or password');
}

// Remove password from response
unset($customer['Password']);

// Set session variables
$_SESSION['customer_id'] = $customer['Customer_ID'];
$_SESSION['customer_email'] = $customer['Email'];
$_SESSION['customer_name'] = $customer['First_name'] . ' ' . $customer['Last_name'];

// Return success response
jsonResponse(true, $customer, 'Login successful');

$conn->close();
?>
