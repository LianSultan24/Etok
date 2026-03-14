<?php
/**
 * ETOK Car AC Services — Send Email API
 * Handles sending of confirmation, reminder, and declined emails
 */

ob_start();

require_once 'config.php';
require_once 'send_email.php';

ob_end_clean();
header('Content-Type: application/json');

function sendJson($success, $message, $data = null) {
    while (ob_get_level()) ob_end_clean();
    $response = ['success' => $success, 'message' => $message];
    if ($data !== null) $response['data'] = $data;
    echo json_encode($response);
    exit;
}

$conn   = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    sendJson(false, 'Invalid request method.');
}

handleSendEmail($conn);
$conn->close();

function handleSendEmail($conn) {
    $data = json_decode(file_get_contents('php://input'), true);

    $appointmentId = intval($data['Appointment_ID'] ?? 0);
    $emailType     = trim($data['Email_Type']     ?? '');
    $declineReason = trim($data['Decline_Reason'] ?? 'No reason specified'); // ✅ FIX 1: extract before use

    if (!$appointmentId) {
        sendJson(false, 'Invalid appointment ID.');
    }

    // ✅ FIX 2: 'declined' added to allowed types
    if (!in_array($emailType, ['confirmation', 'reminder', 'declined'])) {
        sendJson(false, 'Invalid email type. Must be confirmation, reminder, or declined.');
    }

    // ── Get appointment + customer details ────────────────
    $stmt = $conn->prepare(
        "SELECT 
            a.*,
            CONCAT(c.First_name, ' ', c.Last_name) AS Customer_Name,
            c.Email  AS Customer_Email,
            s.Service_Name
         FROM appointment_tb a
         LEFT JOIN customer_tb c ON a.Customer_ID = c.Customer_ID
         LEFT JOIN service_tb  s ON a.Service_ID  = s.Service_ID
         WHERE a.Appointment_ID = ?
         LIMIT 1"
    );
    $stmt->bind_param('i', $appointmentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    if (!$result || $result->num_rows === 0) {
        sendJson(false, 'Appointment #' . $appointmentId . ' not found.');
    }

    $appointmentData = $result->fetch_assoc();

    if (empty($appointmentData['Customer_Email'])) {
        sendJson(false, 'No email address found for this customer.');
    }

    // ── Send email based on type ──────────────────────────
    ob_start();

    if ($emailType === 'confirmation') {
        $emailResult = sendAppointmentConfirmation($appointmentData);

    } elseif ($emailType === 'reminder') {
        $emailResult = sendAppointmentReminder($appointmentData, false);

    } elseif ($emailType === 'declined') {
        $appointmentData['Decline_Reason'] = $declineReason; // ✅ FIX 3: $declineReason now defined
        $emailResult = sendAppointmentDeclined($appointmentData);
    }

    ob_end_clean();

    // ── Log email sent ────────────────────────────────────
    try {
        $logType = ($emailType === 'reminder') ? 'manual_reminder' : $emailType;
        logEmailSent(
            $appointmentId,
            $logType,
            $appointmentData['Customer_Email'],
            $emailResult['success'] ?? false
        );
    } catch (Exception $e) {
        error_log('logEmailSent error: ' . $e->getMessage());
    }

    // ── Respond ───────────────────────────────────────────
    if (!empty($emailResult['success'])) {
        sendJson(true, 'Email sent successfully to ' . $appointmentData['Customer_Email']);
    } else {
        $errMsg = $emailResult['message'] ?? $emailResult['error'] ?? 'Unknown error occurred.';
        sendJson(false, 'Email failed: ' . $errMsg);
    }
}
?>