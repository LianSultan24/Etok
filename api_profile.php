<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// ── Own JSON response — do NOT use db.php (it sets its own headers & jsonResponse) ──
function respond($success, $message = '', $data = null) {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit;
}

// Must be logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    respond(false, 'Unauthorized.');
}
if (!isset($_SESSION['user_id'])) {
    respond(false, 'Session expired. Please log in again.');
}

// Connect directly — same credentials as db.php but without the header side-effects
$conn = new mysqli('localhost', 'root', '', 'admin_system_db');
if ($conn->connect_error) {
    respond(false, 'Database connection failed.');
}

$userId = (int)$_SESSION['user_id'];
$body   = json_decode(file_get_contents('php://input'), true);
$action = $body['action'] ?? '';


// ════════════════════════════════════════════════
//  UPDATE DETAILS
// ════════════════════════════════════════════════
if ($action === 'update_details') {

    $firstName = trim($body['first_name']     ?? '');
    $lastName  = trim($body['last_name']      ?? '');
    $email     = trim($body['email']          ?? '');
    $contact   = trim($body['contact_number'] ?? '');

    if (!$firstName || !$lastName || !$email || !$contact) {
        respond(false, 'All fields are required.');
    }
    if (strlen($firstName) < 2 || preg_match('/\d/', $firstName)) {
        respond(false, 'First name must be at least 2 characters and contain no numbers.');
    }
    if (strlen($lastName) < 2 || preg_match('/\d/', $lastName)) {
        respond(false, 'Last name must be at least 2 characters and contain no numbers.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(false, 'Enter a valid email address (e.g. name@email.com).');
    }
    if (!preg_match('/^\d{10,13}$/', $contact)) {
        respond(false, 'Contact number must be 10 to 13 digits (numbers only).');
    }

    // Check email not taken by another user
    $stmt = $conn->prepare("SELECT User_ID FROM users WHERE Email = ? AND User_ID != ?");
    $stmt->bind_param('si', $email, $userId);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        respond(false, 'This email is already used by another account.');
    }
    $stmt->close();

    // Update
    $fullName = $firstName . ' ' . $lastName;
    $stmt = $conn->prepare("
        UPDATE users
        SET First_name     = ?,
            Last_name      = ?,
            Username       = ?,
            Email          = ?,
            Contact_Number = ?
        WHERE User_ID = ?
    ");
    $stmt->bind_param('sssssi', $firstName, $lastName, $fullName, $email, $contact, $userId);

    if ($stmt->execute()) {
        $_SESSION['first_name'] = $firstName;
        $_SESSION['last_name']  = $lastName;
        $_SESSION['username']   = $fullName;
        $_SESSION['email']      = $email;
        $_SESSION['contact']    = $contact;
        respond(true, 'Profile updated successfully.');
    } else {
        respond(false, 'Database error. Please try again.');
    }
    $stmt->close();
}


// ════════════════════════════════════════════════
//  CHANGE PASSWORD
// ════════════════════════════════════════════════
elseif ($action === 'change_password') {

    $currentPw = $body['current_password'] ?? '';
    $newPw     = $body['new_password']     ?? '';

    if (!$currentPw)        respond(false, 'Current password is required.');
    if (!$newPw)            respond(false, 'New password is required.');
    if (strlen($newPw) < 8) respond(false, 'New password must be at least 8 characters.');
    if (!preg_match('/[A-Z]/', $newPw))        respond(false, 'New password must include at least one uppercase letter (A-Z).');
    if (!preg_match('/[a-z]/', $newPw))        respond(false, 'New password must include at least one lowercase letter (a-z).');
    if (!preg_match('/[0-9]/', $newPw))        respond(false, 'New password must include at least one number (0-9).');
    if (!preg_match('/[^A-Za-z0-9]/', $newPw)) respond(false, 'New password must include at least one special character (!@#$%^&* etc).');

    // Fetch stored password
    $stmt = $conn->prepare("SELECT Password FROM users WHERE User_ID = ?");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) respond(false, 'User not found.');

    // Verify current password
    if (!password_verify($currentPw, $row['Password'])) {
        respond(false, 'Incorrect current password. Please try again.');
    }

    // Cannot reuse same password
    if (password_verify($newPw, $row['Password'])) {
        respond(false, 'New password cannot be the same as your current password.');
    }

    // Save new password
    $hashed = password_hash($newPw, PASSWORD_DEFAULT);
    $stmt   = $conn->prepare("UPDATE users SET Password = ? WHERE User_ID = ?");
    $stmt->bind_param('si', $hashed, $userId);

    if ($stmt->execute()) {
        respond(true, 'Password updated successfully.');
    } else {
        respond(false, 'Database error. Please try again.');
    }
    $stmt->close();

} else {
    respond(false, 'Unknown action.');
}

$conn->close();