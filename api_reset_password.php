<?php
/**
 * Reset Password API - FIXED VERSION
 * Resets customer password after email verification
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    jsonResponse(false, null, 'Only POST method is allowed');
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (empty($data['email']) || empty($data['verification_code']) || empty($data['new_password'])) {
    jsonResponse(false, null, 'Email, verification code, and new password are required');
    exit;
}

$email = $conn->real_escape_string(trim(strtolower($data['email'])));
$code = $conn->real_escape_string(trim($data['verification_code']));
$newPassword = $data['new_password'];

// Validate password strength
if (strlen($newPassword) < 8) {
    jsonResponse(false, null, 'Password must be at least 8 characters long');
    exit;
}

if (!preg_match('/[a-zA-Z]/', $newPassword)) {
    jsonResponse(false, null, 'Password must contain at least one letter');
    exit;
}

if (!preg_match('/[0-9]/', $newPassword)) {
    jsonResponse(false, null, 'Password must contain at least one number');
    exit;
}

// DEBUG: Log what we're checking
error_log("Reset password - Email: $email, Code: $code");

// Verify the code is valid and not expired
$verifySql = "SELECT * FROM verification_codes 
              WHERE email = '$email' 
              AND code = '$code'
              ORDER BY created_at DESC 
              LIMIT 1";

$verifyResult = $conn->query($verifySql);

// DEBUG: Log query result
error_log("Verification query returned " . ($verifyResult ? $verifyResult->num_rows : 0) . " rows");

if (!$verifyResult || $verifyResult->num_rows === 0) {
    jsonResponse(false, null, 'Invalid verification code. Please check and try again.');
    exit;
}

$codeData = $verifyResult->fetch_assoc();

// Check if expired
if (strtotime($codeData['expires_at']) < time()) {
    jsonResponse(false, null, 'Verification code has expired. Please request a new code.');
    exit;
}

// Check if customer exists
$checkSql = "SELECT Customer_ID FROM customer_tb WHERE Email = '$email'";
$checkResult = $conn->query($checkSql);

if (!$checkResult || $checkResult->num_rows === 0) {
    jsonResponse(false, null, 'Customer account not found');
    exit;
}

// Hash new password
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

// Update password
$updateSql = "UPDATE customer_tb 
              SET Password = '$hashedPassword' 
              WHERE Email = '$email'";

if ($conn->query($updateSql)) {
    // NOW delete the used verification code
    $deleteSql = "DELETE FROM verification_codes WHERE email = '$email'";
    $conn->query($deleteSql);
    
    error_log("Password reset successful for: $email");
    
    jsonResponse(true, [
        'email' => $email
    ], 'Password reset successful');
} else {
    error_log("Password update failed: " . $conn->error);
    jsonResponse(false, null, 'Failed to reset password: ' . $conn->error);
}

$conn->close();
?>