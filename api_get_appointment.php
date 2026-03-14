<?php
/**
 * Get Customer Appointments API
 * File: api_get_appointments.php
 * Place in: C:\xampp\htdocs\etok2\
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'GET') {
    jsonResponse(false, null, 'Only GET method is allowed');
    exit;
}

// Get customer_id from query parameter
$customerId = isset($_GET['customer_id']) ? intval($_GET['customer_id']) : null;

if (!$customerId) {
    jsonResponse(false, null, 'Customer ID is required');
    exit;
}

// Simple query - no JOIN needed
$sql = "SELECT 
            Appointment_ID,
            Service_type,
            Car_type,
            Car_Model,
            Appointment_date,
            Appointment_time,
            Location,
            Status,
            Additional_Details,
            Decline_Reason,
            Created_at,
            CASE 
                WHEN Service_Mode = 1 THEN 'Home Service'
                WHEN Service_Mode = 2 THEN 'Store Service'
                ELSE 'Store Service'
            END as Service_Mode_Name,
            Service_Mode
        FROM appointment_tb
        WHERE Customer_ID = $customerId
        ORDER BY Appointment_date DESC, Appointment_time DESC";

$result = $conn->query($sql);

if ($result) {
    $appointments = [];
    
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
    
    jsonResponse(true, $appointments, 'Success');
} else {
    jsonResponse(false, null, 'Error: ' . $conn->error);
}

$conn->close();
?>