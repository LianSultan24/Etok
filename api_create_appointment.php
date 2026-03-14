<?php
/**
 * Create Appointment API
 * Handles booking appointments from Flutter app
 * Supports both Store Service and Home Service modes
 */

require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    jsonResponse(false, null, 'Only POST method is allowed');
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
$required = [
    'customer_id',
    'service',
    'service_mode',
    'car_type',
    'car_model',
    'date',
    'time',
    'full_name',
    'contact',
    'email'
];

foreach ($required as $field) {
    if (empty($data[$field])) {
        jsonResponse(false, null, "Field '$field' is required");
        exit;
    }
}

// Sanitize input
$customerId = intval($data['customer_id']);
$service = $conn->real_escape_string($data['service']);
$serviceMode = $conn->real_escape_string($data['service_mode']); // 'home' or 'store'
$carType = $conn->real_escape_string($data['car_type']);
$carModel = $conn->real_escape_string($data['car_model']);
$date = $conn->real_escape_string($data['date']);
$time = $conn->real_escape_string($data['time']);
$fullName = $conn->real_escape_string($data['full_name']);
$contact = $conn->real_escape_string($data['contact']);
$email = $conn->real_escape_string($data['email']);
$additionalDetails = isset($data['additional_details']) ? 
    $conn->real_escape_string($data['additional_details']) : '';
$latitude = isset($data['latitude']) ? floatval($data['latitude']) : null;
$longitude = isset($data['longitude']) ? floatval($data['longitude']) : null;
// Location handling
$location = '';
if ($serviceMode === 'home') {
    // Home Service: address is required
    if (empty($data['address'])) {
        jsonResponse(false, null, 'Address is required for Home Service');
        exit;
    }
    $location = $conn->real_escape_string($data['address']);
} else {
    // Store Service: use store address
    $location = 'ETOK Car AC Services - Macanhan, Carmen, Cagayan de Oro City';
}

// Get Service_ID from service name
$serviceQuery = "SELECT Service_ID FROM service_tb WHERE Service_Name = '$service' LIMIT 1";
$serviceResult = $conn->query($serviceQuery);

$serviceId = null;
if ($serviceResult && $serviceResult->num_rows > 0) {
    $serviceRow = $serviceResult->fetch_assoc();
    $serviceId = $serviceRow['Service_ID'];
}

// Get Service_Mode ID (1 = Home Service, 2 = Store Service)
$serviceModeId = ($serviceMode === 'home') ? 1 : 2;

// Validate date based on service mode
$dayOfWeek = date('N', strtotime($date)); // 1 (Mon) to 7 (Sun)

if ($serviceMode === 'home') {
    // Home Service: Only Saturdays (6)
    if ($dayOfWeek != 6) {
        jsonResponse(false, null, 'Home Service is only available on Saturdays');
        exit;
    }
} else {
    // Store Service: Monday to Friday (1-5)
    if ($dayOfWeek == 6 || $dayOfWeek == 7) {
        jsonResponse(false, null, 'Store Service is only available on weekdays (Monday-Friday)');
        exit;
    }
}

// Check if time slot is already booked
$checkSql = "SELECT Appointment_ID 
             FROM appointment_tb 
             WHERE Appointment_date = '$date' 
             AND Appointment_time = '$time'
             AND Status != 'cancelled'";

$checkResult = $conn->query($checkSql);
if ($checkResult && $checkResult->num_rows > 0) {
    jsonResponse(false, null, 'This time slot is already booked. Please select another time.');
    exit;
}

// Insert appointment
$sql = "INSERT INTO appointment_tb (
    Service_type,
    Car_type,
    Car_Model,
    Appointment_date,
    Appointment_time,
    Location,
    Latitude,
    Longitude,
    Status,
    Created_at,
    Updated_at,
    User_ID,
    Customer_ID,
    Service_ID,
    Service_Mode
) VALUES (
    '$service',
    '$carType',
    '$carModel',
    '$date',
    '$time',
    '$location',
    " . ($latitude !== null ? $latitude : 'NULL') . ",
    " . ($longitude !== null ? $longitude : 'NULL') . ",
    'pending',
    NOW(),
    NOW(),
    NULL,
    $customerId,
    " . ($serviceId ? $serviceId : 'NULL') . ",
    $serviceModeId
)";

if ($conn->query($sql)) {
    $appointmentId = $conn->insert_id;
    
    // Log the appointment creation in history
    $historyNote = "New appointment created - Service: $service, Mode: " . 
                   ($serviceMode === 'home' ? 'Home Service' : 'Store Service') . 
                   ", Date: $date $time";
    
    $historySql = "INSERT INTO history_tb (Action, Details, User_ID, Created_at) 
                   VALUES ('appointment_created', '$historyNote', NULL, NOW())";
    $conn->query($historySql);
    
    // Prepare response data
    $responseData = [
        'appointment_id' => $appointmentId,
        'service' => $service,
        'service_mode' => $serviceMode === 'home' ? 'Home Service' : 'Store Service',
        'car' => "$carType - $carModel",
        'date' => date('F d, Y', strtotime($date)),
        'time' => $time,
        'location' => $location,
        'status' => 'pending',
        'message' => 'Your appointment has been submitted and is pending approval.'
    ];
    
    jsonResponse(true, $responseData, 'Appointment created successfully');
} else {
    jsonResponse(false, null, 'Failed to create appointment: ' . $conn->error);
}

$conn->close();
?>