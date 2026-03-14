<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Check if user is logged in
function checkLogin() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header('Location: login.php');
        exit();
    }
}

// Check if user is admin
function checkAdminAccess() {
    checkLogin();
    if ($_SESSION['role'] !== 'Admin') {
        if ($_SESSION['role'] === 'Staff') {
            header('Location: staff_dashboard.php');
        } else {
            header('Location: login.php');
        }
        exit();
    }
}

// Check if user is staff
function checkStaffAccess() {
    checkLogin();
    if ($_SESSION['role'] !== 'Staff') {
        if ($_SESSION['role'] === 'Admin') {
            header('Location: admin_dashboard.php');
        } else {
            header('Location: login.php');
        }
        exit();
    }
}

// Get logged in user info — now includes first_name, last_name, contact
function getUserInfo() {
    if (!isset($_SESSION['user_id'])) return null;

    // Build full name: prefer first+last, fallback to username
    $firstName = $_SESSION['first_name'] ?? '';
    $lastName  = $_SESSION['last_name']  ?? '';
    $fullName  = trim($firstName . ' ' . $lastName);
    if (!$fullName) $fullName = $_SESSION['username'] ?? 'User';

    return [
        'id'         => $_SESSION['user_id'],
        'name'       => $fullName,
        'first_name' => $firstName,
        'last_name'  => $lastName,
        'email'      => $_SESSION['email']   ?? '',
        'contact'    => $_SESSION['contact'] ?? '',
        'role'       => $_SESSION['role']    ?? ''
    ];
}
?>