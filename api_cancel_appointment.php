<?php
/**
 * Cancel Appointment API
 * Allows customer to cancel their appointment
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
if (empty($data['appointment_id'])) {
    jsonResponse(false, null, 'Appointment ID is required');
    exit;
}

$appointmentId = intval($data['appointment_id']);

// Get appointment details first
$checkSql = "SELECT Appointment_ID, Status, Customer_ID, Appointment_date, Appointment_time 
             FROM appointment_tb 
             WHERE Appointment_ID = $appointmentId";

$checkResult = $conn->query($checkSql);

if (!$checkResult || $checkResult->num_rows === 0) {
    jsonResponse(false, null, 'Appointment not found');
    exit;
}

$appointment = $checkResult->fetch_assoc();

// Check if already cancelled
if ($appointment['Status'] === 'cancelled') {
    jsonResponse(false, null, 'This appointment is already cancelled');
    exit;
}

// Check if already completed
if ($appointment['Status'] === 'completed') {
    jsonResponse(false, null, 'Cannot cancel a completed appointment');
    exit;
}

// Update status to cancelled
$updateSql = "UPDATE appointment_tb 
              SET Status = 'cancelled', Updated_at = NOW() 
              WHERE Appointment_ID = $appointmentId";

if ($conn->query($updateSql)) {
    // Log cancellation in history
    $historyNote = "Appointment #$appointmentId cancelled - Date: {$appointment['Appointment_date']} {$appointment['Appointment_time']}";
    $historySql = "INSERT INTO history_tb (Action, Details, User_ID, Created_at) 
                   VALUES ('appointment_cancelled', '$historyNote', NULL, NOW())";
    $conn->query($historySql);
    
    jsonResponse(true, [
        'appointment_id' => $appointmentId,
        'status' => 'cancelled'
    ], 'Appointment cancelled successfully');
} else {
    jsonResponse(false, null, 'Failed to cancel appointment: ' . $conn->error);
}

$conn->close();
?>