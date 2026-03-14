<?php
/**
 * Check Active Appointment Count API
 * File: check_active_appointments.php
 * Place in: C:\xampp\htdocs\etok2\
 *
 * Option C — Max 3 concurrent active appointments per customer
 * Active = any status NOT IN ('cancelled', 'completed', 'declined')
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'GET') {
    jsonResponse(false, null, 'Only GET method is allowed');
    exit;
}

$customerId = isset($_GET['customer_id']) ? intval($_GET['customer_id']) : 0;

if (!$customerId) {
    jsonResponse(false, null, 'customer_id is required');
    exit;
}

// ✅ Count active appointments (pending + approved only)
$sql = "SELECT COUNT(*) AS active_count 
        FROM appointment_tb 
        WHERE Customer_ID = $customerId 
        AND LOWER(Status) NOT IN ('cancelled', 'completed', 'declined')";

$result = $conn->query($sql);

if ($result) {
    $row = $result->fetch_assoc();
    $count = (int) $row['active_count'];
    $maxAllowed = 3;
    $canBook = $count < $maxAllowed;

    jsonResponse(true, [
        'active_count'  => $count,
        'max_allowed'   => $maxAllowed,
        'can_book'      => $canBook,
        'remaining'     => max(0, $maxAllowed - $count),
    ], $canBook ? 'Can book' : 'Appointment limit reached');
} else {
    jsonResponse(false, null, 'Error: ' . $conn->error);
}

$conn->close();
?>