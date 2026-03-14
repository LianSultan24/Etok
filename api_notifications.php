<?php
/**
 * api_notifications.php  (UPDATED)
 * Returns ALL appointment updates for the customer
 * Every status change = new notification
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'GET') {
    jsonResponse(false, null, 'Only GET method is allowed');
    exit;
}

$customerId = isset($_GET['customer_id']) ? intval($_GET['customer_id']) : 0;

if ($customerId === 0) {
    jsonResponse(false, null, 'Customer ID is required');
    exit;
}

// Fetch ALL appointments for this customer (all statuses, all updates)
// No limit so Flutter can track every status change
$sql = "SELECT 
            a.Appointment_ID,
            a.Service_type,
            a.Car_type,
            a.Car_Model,
            a.Appointment_date,
            a.Appointment_time,
            a.Location,
            a.Status,
            a.Updated_at,
            a.Created_at,
            s.Service_Name
        FROM appointment_tb a
        LEFT JOIN service_tb s ON a.Service_ID = s.Service_ID
        WHERE a.Customer_ID = $customerId
        ORDER BY a.Updated_at DESC
        LIMIT 50";

$result = $conn->query($sql);

if (!$result) {
    jsonResponse(false, null, 'Failed to fetch: ' . $conn->error);
    exit;
}

$appointments = [];
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

jsonResponse(true, [
    'appointments' => $appointments,
    'total' => count($appointments),
    'fetched_at' => date('Y-m-d H:i:s')
], 'Notifications fetched');

$conn->close();
?>