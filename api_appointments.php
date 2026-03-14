<?php
require_once 'config.php';
// ... other requires ...
ob_end_clean();
header('Content-Type: application/json');

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        handleGet($conn);
        break;
    case 'POST':
        handlePost($conn);
        break;
    case 'PUT':
        handlePut($conn);
        break;
    case 'DELETE':
        handleDelete($conn);
        break;
    default:
        jsonResponse(false, null, 'Invalid request method');
}

// GET - Fetch appointments
function handleGet($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;
    $status = isset($_GET['status']) ? $_GET['status'] : null;
    $service_id = isset($_GET['service_id']) ? intval($_GET['service_id']) : null;
    $search = isset($_GET['search']) ? $_GET['search'] : null;
    
    $sql = "SELECT 
                a.Appointment_ID,
                a.Service_type,
                a.Car_type,
                a.Car_Model,
                a.Appointment_date,
                a.Appointment_time,
                a.Location,
                a.Status,
                a.Service_Mode,
                a.Decline_Reason,
                a.Additional_Details,
                a.Created_at,
                a.Updated_at,
                a.User_ID,
                a.Customer_ID,
                a.Service_ID,
                CONCAT(c.First_name, ' ', c.Last_name) as Customer_Name,
                c.Email as Customer_Email,
                c.Contact_number as Customer_Contact,
                s.Service_Name,
                u.Username as User_Name
            FROM appointment_tb a
            LEFT JOIN customer_tb c ON a.Customer_ID = c.Customer_ID
            LEFT JOIN service_tb s ON a.Service_ID = s.Service_ID
            LEFT JOIN users u ON a.User_ID = u.User_ID
            WHERE 1=1";
    
    // Apply filters
    if ($id) {
        $sql .= " AND a.Appointment_ID = $id";
    }
    
    if ($status) {
        $sql .= " AND a.Status = '" . $conn->real_escape_string($status) . "'";
    }
    
    if ($service_id) {
        $sql .= " AND a.Service_ID = $service_id";
    }
    
    if ($search) {
        $search = $conn->real_escape_string($search);
        $sql .= " AND (
            CONCAT(c.First_name, ' ', c.Last_name) LIKE '%$search%' OR
            a.Car_Model LIKE '%$search%' OR
            a.Location LIKE '%$search%' OR
            a.Car_type LIKE '%$search%'
        )";
    }
    
    $sql .= " ORDER BY a.Created_at DESC";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $appointments = [];
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
        jsonResponse(true, $appointments, 'Appointments fetched successfully');
    } else {
        jsonResponse(false, null, 'Error fetching appointments: ' . $conn->error);
    }
}

// POST - Create appointment
function handlePost($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
        // ✅ OPTION C — Max 3 active appointments per customer
        $customer_id = intval($data['Customer_ID'] ?? 0);
        if ($customer_id) {
            $maxActive = 3;
            $chkSql = "SELECT COUNT(*) AS active_count 
                       FROM appointment_tb 
                       WHERE Customer_ID = $customer_id 
                       AND LOWER(Status) NOT IN ('cancelled', 'completed', 'declined')";
            $chkResult = $conn->query($chkSql);
            if ($chkResult) {
                $activeCount = (int) $chkResult->fetch_assoc()['active_count'];
                if ($activeCount >= $maxActive) {
                    jsonResponse(false, [
                        'limit_reached' => true,
                        'active_count'  => $activeCount,
                        'max_allowed'   => $maxActive,
                    ], "Booking limit reached. You have $activeCount active appointment(s). Maximum is $maxActive at a time.");
                    return;
                }
            }
        }
    $service_type = $conn->real_escape_string($data['Service_type']);
    $car_type = $conn->real_escape_string($data['Car_type']);
    $car_model = $conn->real_escape_string($data['Car_Model']);
    $appointment_date = $conn->real_escape_string($data['Appointment_date']);
    $appointment_time = $conn->real_escape_string($data['Appointment_time']);
    $location = $conn->real_escape_string($data['Location']);
    $status = isset($data['Status']) ? $conn->real_escape_string($data['Status']) : 'pending';
    $user_id = intval($data['User_ID']);
    $customer_id = intval($data['Customer_ID']);
    $service_id = intval($data['Service_ID']);
    
    $sql = "INSERT INTO appointment_tb (
                Service_type, Car_type, Car_Model, Appointment_date, 
                Appointment_time, Location, Status, User_ID, 
                Customer_ID, Service_ID, Created_at, Updated_at
            ) VALUES (
                '$service_type', '$car_type', '$car_model', '$appointment_date',
                '$appointment_time', '$location', '$status', $user_id,
                $customer_id, $service_id, NOW(), NOW()
            )";
    
    if ($conn->query($sql)) {
        jsonResponse(true, ['id' => $conn->insert_id], 'Appointment created successfully');
    } else {
        jsonResponse(false, null, 'Error creating appointment: ' . $conn->error);
    }
}

// ═══════════════════════════════════════ PUT
function handlePut($conn) {
    $data = json_decode(file_get_contents('php://input'), true);

    $id            = intval($data['Appointment_ID'] ?? 0);
    $newStatus     = strtolower(trim($data['Status'] ?? ''));
    // ✅ Read Decline_Reason from JS
    $declineReason = trim($data['Decline_Reason'] ?? '');

    if (!$id || !$newStatus) {
        jsonResponse(false, null, 'Missing Appointment_ID or Status');
        return;
    }

    $checkResult = $conn->query("SELECT Status FROM appointment_tb WHERE Appointment_ID = $id");
    if (!$checkResult || $checkResult->num_rows == 0) {
        jsonResponse(false, null, 'Appointment not found');
        return;
    }
    $oldStatus = strtolower($checkResult->fetch_assoc()['Status']);

    $statusVal = $conn->real_escape_string($newStatus);

    if ($newStatus === 'declined') {
        // ✅ Use provided reason, fallback if empty
        $reason    = $declineReason !== '' ? $declineReason : 'No reason provided.';
        $reasonVal = $conn->real_escape_string($reason);
        $detailVal = $conn->real_escape_string('Declined: ' . $reason);

        $sql = "UPDATE appointment_tb
                SET Status             = '$statusVal',
                    Decline_Reason     = '$reasonVal',
                    Updated_at         = NOW()
                WHERE Appointment_ID   = $id";
    } else {
        $sql = "UPDATE appointment_tb
                SET Status     = '$statusVal',
                    Updated_at = NOW()
                WHERE Appointment_ID = $id";
    }

    if ($conn->query($sql)) {
        if ($oldStatus !== 'approved' && $newStatus === 'approved') {
            $detailsSql = "SELECT a.*,
                            CONCAT(c.First_name,' ',c.Last_name) as Customer_Name,
                            c.Email as Customer_Email,
                            s.Service_Name
                           FROM appointment_tb a
                           LEFT JOIN customer_tb c ON a.Customer_ID = c.Customer_ID
                           LEFT JOIN service_tb s ON a.Service_ID = s.Service_ID
                           WHERE a.Appointment_ID = $id";
            $dr = $conn->query($detailsSql);
            if ($dr && $dr->num_rows > 0) {
                $apt = $dr->fetch_assoc();
                require_once 'send_email.php';
                $emailResult = sendAppointmentConfirmation($apt);
                logEmailSent($id, 'confirmation', $apt['Customer_Email'], $emailResult['success']);
                scheduleAutoReminder($conn, $id, $apt['Appointment_date'], $apt['Appointment_time']);
            }
        }
        jsonResponse(true, null, 'Appointment status updated successfully');
    } else {
        jsonResponse(false, null, 'Error: ' . $conn->error);
    }
}

function scheduleAutoReminder($conn, $appointmentId, $date, $time) {
    $appointmentDateTime = $date . ' ' . $time;
    $reminderTime = date('Y-m-d H:i:s', strtotime($appointmentDateTime) - (8 * 3600));
    $sql = "INSERT INTO reminder_schedule (Appointment_ID, Reminder_Time, Status)
            VALUES ($appointmentId, '$reminderTime', 'pending')
            ON DUPLICATE KEY UPDATE Reminder_Time = '$reminderTime', Status = 'pending'";
    $conn->query($sql);
}

// DELETE - Archive appointment (move to archive table)
function handleDelete($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;

    if (!$id) {
        jsonResponse(false, null, 'Appointment ID is required');
        return;
    }

    // Fetch full row from main table before archiving
    $sql = "SELECT 
                a.Appointment_ID,
                a.Service_type,
                a.Car_type,
                a.Car_Model,
                a.Appointment_date,
                a.Appointment_time,
                a.Location,
                a.Latitude,
                a.Longitude,
                a.Status,
                a.Decline_Reason,
                a.Additional_Details,
                a.Service_Mode,
                a.Created_at,
                a.Updated_at,
                a.User_ID,
                a.Customer_ID,
                a.Service_ID,
                CONCAT(c.First_name, ' ', c.Last_name) as Customer_Name,
                c.Email    as Customer_Email,
                c.Contact_number as Customer_Contact,
                s.Service_Name,
                u.Username as User_Name
            FROM appointment_tb a
            LEFT JOIN customer_tb c ON a.Customer_ID = c.Customer_ID
            LEFT JOIN service_tb  s ON a.Service_ID  = s.Service_ID
            LEFT JOIN users       u ON a.User_ID     = u.User_ID
            WHERE a.Appointment_ID = $id";

    $result = $conn->query($sql);

    if (!$result || $result->num_rows === 0) {
        jsonResponse(false, null, 'Appointment not found');
        return;
    }

    $apt = $result->fetch_assoc();

    // ✅ Safely escape nullable fields
    $declineReason     = isset($apt['Decline_Reason']) && $apt['Decline_Reason'] !== ''
                         ? "'" . $conn->real_escape_string($apt['Decline_Reason']) . "'"
                         : 'NULL';
    $additionalDetails = isset($apt['Additional_Details']) && $apt['Additional_Details'] !== ''
                         ? "'" . $conn->real_escape_string($apt['Additional_Details']) . "'"
                         : 'NULL';
    $latitude          = is_numeric($apt['Latitude'])  ? $apt['Latitude']  : 'NULL';
    $longitude         = is_numeric($apt['Longitude']) ? $apt['Longitude'] : 'NULL';
    $userId            = $apt['User_ID']    ? intval($apt['User_ID'])    : 'NULL';
    $customerId        = $apt['Customer_ID'] ? intval($apt['Customer_ID']) : 'NULL';
    $serviceId         = $apt['Service_ID']  ? intval($apt['Service_ID'])  : 'NULL';

    $archive_sql = "INSERT INTO appointment_archive_tb (
                        Appointment_ID,
                        Service_type, Car_type, Car_Model,
                        Appointment_date, Appointment_time,
                        Location, Latitude, Longitude,
                        Status, Decline_Reason, Additional_Details,
                        Service_Mode,
                        Created_at, Updated_at, Archived_at,
                        User_ID, Customer_ID, Service_ID,
                        Customer_Name, Customer_Email, Customer_Contact,
                        Service_Name, User_Name
                    ) VALUES (
                        {$apt['Appointment_ID']},
                        '" . $conn->real_escape_string($apt['Service_type'])      . "',
                        '" . $conn->real_escape_string($apt['Car_type'])           . "',
                        '" . $conn->real_escape_string($apt['Car_Model'])          . "',
                        '" . $apt['Appointment_date']                              . "',
                        '" . $apt['Appointment_time']                              . "',
                        '" . $conn->real_escape_string($apt['Location'] ?? '')     . "',
                        $latitude,
                        $longitude,
                        '" . $conn->real_escape_string($apt['Status'])             . "',
                        $declineReason,
                        $additionalDetails,
                        '" . $conn->real_escape_string($apt['Service_Mode'] ?? '') . "',
                        '" . $apt['Created_at']                                    . "',
                        '" . $apt['Updated_at']                                    . "',
                        NOW(),
                        $userId, $customerId, $serviceId,
                        '" . $conn->real_escape_string($apt['Customer_Name']    ?? '') . "',
                        '" . $conn->real_escape_string($apt['Customer_Email']   ?? '') . "',
                        '" . $conn->real_escape_string($apt['Customer_Contact'] ?? '') . "',
                        '" . $conn->real_escape_string($apt['Service_Name']     ?? '') . "',
                        '" . $conn->real_escape_string($apt['User_Name']        ?? '') . "'
                    )";

    if ($conn->query($archive_sql)) {
        // ✅ Only delete from main table after successful archive
        if ($conn->query("DELETE FROM appointment_tb WHERE Appointment_ID = $id")) {
            jsonResponse(true, null, 'Appointment archived successfully');
        } else {
            jsonResponse(false, null, 'Archived but failed to delete original: ' . $conn->error);
        }
    } else {
        jsonResponse(false, null, 'Error archiving appointment: ' . $conn->error);
    }
}
?>
