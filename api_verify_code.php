<?php
/**
 * Verify Code API - FIXED VERSION
 * Verifies the 6-digit code sent to customer email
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
if (empty($data['email']) || empty($data['code'])) {
    jsonResponse(false, null, 'Email and verification code are required');
    exit;
}

$email = $conn->real_escape_string(trim(strtolower($data['email'])));
$code = $conn->real_escape_string(trim($data['code']));

// Validate code format (6 digits)
if (!preg_match('/^\d{6}$/', $code)) {
    jsonResponse(false, null, 'Invalid verification code format');
    exit;
}

// DEBUG: Check what we're looking for
error_log("Looking for code: $code for email: $email");

// Check verification code (DON'T DELETE YET!)
$sql = "SELECT * FROM verification_codes 
        WHERE email = '$email' 
        AND code = '$code'
        ORDER BY created_at DESC 
        LIMIT 1";

$result = $conn->query($sql);

// DEBUG: Log query result
error_log("Query returned " . $result->num_rows . " rows");

if (!$result || $result->num_rows === 0) {
    // Check if code exists but expired
    $expiredSql = "SELECT * FROM verification_codes 
                   WHERE email = '$email' 
                   AND code = '$code'
                   ORDER BY created_at DESC 
                   LIMIT 1";
    
    $expiredResult = $conn->query($expiredSql);
    
    if ($expiredResult && $expiredResult->num_rows > 0) {
        $row = $expiredResult->fetch_assoc();
        
        // Check if expired
        if (strtotime($row['expires_at']) < time()) {
            jsonResponse(false, null, 'Verification code has expired. Please request a new code.');
        } else {
            // Code exists and not expired, but something else is wrong
            jsonResponse(false, null, 'Verification code is valid but cannot be processed. Please try again.');
        }
    } else {
        // Check if email has ANY code
        $checkEmailSql = "SELECT * FROM verification_codes WHERE email = '$email' ORDER BY created_at DESC LIMIT 1";
        $checkResult = $conn->query($checkEmailSql);
        
        if ($checkResult && $checkResult->num_rows > 0) {
            $lastCode = $checkResult->fetch_assoc();
            error_log("Last code for email: " . $lastCode['code'] . " (expires: " . $lastCode['expires_at'] . ")");
            jsonResponse(false, null, 'Invalid verification code. Please check the code and try again.');
        } else {
            jsonResponse(false, null, 'No verification code found for this email. Please request a new code.');
        }
    }
    exit;
}

// Get the code details
$codeData = $result->fetch_assoc();

// Check if expired
if (strtotime($codeData['expires_at']) < time()) {
    jsonResponse(false, null, 'Verification code has expired. Please request a new code.');
    exit;
}

// Valid code - DON'T delete yet, just mark as verified
// We'll delete it when password is actually reset

jsonResponse(true, [
    'email' => $email,
    'verified' => true,
    'expires_at' => $codeData['expires_at']
], 'Email verified successfully');

$conn->close();
?>