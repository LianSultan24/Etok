<?php
/**
 * Cancel Appointment API — FIXED
 * 
 * FIXES:
 *  1. JSON response is flushed to client FIRST before email is sent
 *  2. Email runs after flush so it never blocks Flutter from getting the response
 *  3. ob_start() disabled so output goes directly to client
 */

require_once 'config.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    jsonResponse(false, null, 'Only POST method is allowed');
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['appointment_id'])) {
    jsonResponse(false, null, 'Appointment ID is required');
    exit;
}

$appointmentId = intval($data['appointment_id']);

// Get appointment details
$sql = "SELECT 
            a.*,
            CONCAT(c.First_name, ' ', c.Last_name) as Customer_Name,
            c.Email as Customer_Email,
            c.Contact_number as Customer_Contact
        FROM appointment_tb a
        LEFT JOIN customer_tb c ON a.Customer_ID = c.Customer_ID
        WHERE a.Appointment_ID = $appointmentId";

$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    jsonResponse(false, null, 'Appointment not found');
    exit;
}

$appointment = $result->fetch_assoc();

if ($appointment['Status'] === 'cancelled') {
    jsonResponse(false, null, 'This appointment is already cancelled');
    exit;
}

if ($appointment['Status'] === 'completed') {
    jsonResponse(false, null, 'Cannot cancel a completed appointment');
    exit;
}

// 6-hour check
try {
    $appointmentDateTime = new DateTime(
        $appointment['Appointment_date'] . ' ' . $appointment['Appointment_time']
    );
    $now = new DateTime();
    $hoursDifference = ($appointmentDateTime->getTimestamp() - $now->getTimestamp()) / 3600;

    if ($hoursDifference < 6) {
        jsonResponse(false, null, 'Cannot cancel appointment within 6 hours of scheduled time');
        exit;
    }
} catch (Exception $e) {
    jsonResponse(false, null, 'Invalid appointment date/time');
    exit;
}

// Update status
$updateSql = "UPDATE appointment_tb 
              SET Status = 'cancelled', Updated_at = NOW() 
              WHERE Appointment_ID = $appointmentId";

if (!$conn->query($updateSql)) {
    jsonResponse(false, null, 'Failed to cancel appointment: ' . $conn->error);
    exit;
}

// Log to history
$customerName   = $conn->real_escape_string($appointment['Customer_Name']);
$appointmentDate = $conn->real_escape_string($appointment['Appointment_date']);
$appointmentTime = $conn->real_escape_string($appointment['Appointment_time']);

$historyNote = "Appointment #$appointmentId cancelled by customer - $customerName - Date: $appointmentDate $appointmentTime";
$conn->query("INSERT INTO history_tb (Action, Details, Created_at) 
              VALUES ('Appointment Cancelled', '$historyNote', NOW())");

// ════════════════════════════════════════════
// ✅ FIX: Send JSON response to Flutter FIRST
//    before doing any email work.
//    This way Flutter never waits for email.
// ════════════════════════════════════════════
$responseData = json_encode([
    'success' => true,
    'data' => [
        'appointment_id' => $appointmentId,
        'status'         => 'cancelled',
    ],
    'message' => 'Appointment cancelled successfully',
]);

// Disable output buffering so response goes immediately
if (ob_get_level()) {
    ob_end_clean();
}

// Set content-length so client knows response is complete
header('Content-Length: ' . strlen($responseData));
header('Connection: close'); // ← tells client connection will close after response

echo $responseData;

// Flush everything to client NOW
flush();
if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request(); // ← works on Nginx/PHP-FPM
}

// ════════════════════════════════════════════
// ✅ Email runs AFTER response is sent
//    Flutter already got its response above.
//    Email failure won't affect the app at all.
// ════════════════════════════════════════════
$conn->close();

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'arlenepantallano5@gmail.com';
    $mail->Password   = 'wbapsvjvvoigtxip';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->Timeout    = 10; // can be generous now — won't block Flutter
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'      => false,
            'verify_peer_name' => false,
        ],
    ];

    $mail->setFrom('arlenepantallano5@gmail.com', 'ETOK Car AC Services');
    $mail->addAddress('arlenepantallano5@gmail.com');

    $serviceMode = match($appointment['Service_Mode'] ?? '') {
        'home_service'  => '🏠 Home Service',
        'store_service' => '🏪 Store Service',
        default         => 'N/A',
    };

    $mail->isHTML(true);
    $mail->Subject = 'Appointment Cancelled - ID #' . $appointmentId;
    $mail->Body    = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
                          color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                td { padding: 12px; border-bottom: 1px solid #ddd; }
                .label { font-weight: bold; width: 150px; color: #555; }
                .value { color: #333; }
                .alert { background: #fff3cd; border-left: 4px solid #ffc107;
                         padding: 15px; margin: 20px 0; border-radius: 4px; }
                .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #999; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>❌ Appointment Cancelled</h1>
                    <p>A customer has cancelled their appointment</p>
                </div>
                <div class='content'>
                    <div class='alert'>
                        <strong>⚠️ Action Required:</strong> An appointment has been cancelled.
                    </div>
                    <h3>Appointment Details:</h3>
                    <table>
                        <tr><td class='label'>Appointment ID:</td><td class='value'><strong>#{$appointmentId}</strong></td></tr>
                        <tr><td class='label'>Customer Name:</td><td class='value'>{$appointment['Customer_Name']}</td></tr>
                        <tr><td class='label'>Contact:</td><td class='value'>{$appointment['Customer_Contact']}</td></tr>
                        <tr><td class='label'>Email:</td><td class='value'>{$appointment['Customer_Email']}</td></tr>
                        <tr><td class='label'>Service:</td><td class='value'>{$appointment['Service_type']}</td></tr>
                        <tr><td class='label'>Service Mode:</td><td class='value'>{$serviceMode}</td></tr>
                        <tr><td class='label'>Car:</td><td class='value'>{$appointment['Car_type']} - {$appointment['Car_Model']}</td></tr>
                        <tr><td class='label'>Scheduled Date:</td><td class='value'>{$appointment['Appointment_date']}</td></tr>
                        <tr><td class='label'>Scheduled Time:</td><td class='value'>{$appointment['Appointment_time']}</td></tr>
                        <tr><td class='label'>Location:</td><td class='value'>{$appointment['Location']}</td></tr>
                        <tr><td class='label'>Cancelled At:</td><td class='value'>" . date('Y-m-d H:i:s') . "</td></tr>
                    </table>
                </div>
                <div class='footer'>
                    <p>© 2026 ETOK Car AC Services — Automated Notification</p>
                </div>
            </div>
        </body>
        </html>
    ";

    $mail->AltBody = "Appointment #{$appointmentId} cancelled by {$appointment['Customer_Name']} — {$appointment['Appointment_date']} {$appointment['Appointment_time']}";
    $mail->send();

} catch (Exception $e) {
    // Email failed — log it but doesn't matter, Flutter already got success
    error_log('Cancel email failed: ' . $e->getMessage());
}
?>