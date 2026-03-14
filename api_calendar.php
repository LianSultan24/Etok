<?php
require_once 'config.php';

$conn = getDBConnection();

$start = isset($_GET['start']) ? $_GET['start'] : null;
$end   = isset($_GET['end'])   ? $_GET['end']   : null;

$sql = "SELECT 
            a.Appointment_ID,
            a.Appointment_date,
            a.Appointment_time,
            a.Status,
            a.Car_type,
            a.Car_Model,
            a.Location,
            CONCAT(c.First_name, ' ', c.Last_name) as Customer_Name,
            s.Service_Name
        FROM appointment_tb a
        LEFT JOIN customer_tb c ON a.Customer_ID = c.Customer_ID
        LEFT JOIN service_tb s ON a.Service_ID = s.Service_ID";

if ($start && $end) {
    $start = $conn->real_escape_string($start);
    $end   = $conn->real_escape_string($end);
    $sql  .= " WHERE a.Appointment_date BETWEEN '$start' AND '$end'";
}

$sql .= " ORDER BY a.Appointment_date ASC, a.Appointment_time ASC";

$result = $conn->query($sql);
$events = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {

        // Bright accent color — used for textColor + dot in JS
        switch ($row['Status']) {
            case 'pending':   $color = '#F5A623'; break;
            case 'approved':  $color = '#4CAF82'; break;
            case 'completed': $color = '#5B9BD5'; break;
            case 'cancelled': $color = '#9E9E9E'; break;
            case 'declined':  $color = '#E57373'; break;
            default:          $color = '#F5A623'; break;
        }

        // Dark pill background — matches screenshot
        switch ($row['Status']) {
            case 'pending':   $bg = '#3d2800'; break;
            case 'approved':  $bg = '#0d2e1a'; break;
            case 'completed': $bg = '#0d1f35'; break;
            case 'cancelled': $bg = '#1f1f1f'; break;
            case 'declined':  $bg = '#3a1010'; break;
            default:          $bg = '#3d2800'; break;
        }

        $time_formatted = date('g:i A', strtotime($row['Appointment_time']));

        $events[] = [
            'id'              => $row['Appointment_ID'],
            'title'           => $row['Customer_Name'],
            'start'           => $row['Appointment_date'] . 'T' . $row['Appointment_time'],
            'backgroundColor' => $bg,
            'borderColor'     => 'transparent',
            'textColor'       => $color,   // ← bright status color, NOT #ffffff
            'extendedProps'   => [
                'customer' => $row['Customer_Name'],
                'service'  => $row['Service_Name'],
                'car'      => $row['Car_type'] . ' - ' . $row['Car_Model'],
                'location' => $row['Location'],
                'status'   => $row['Status'],
                'time'     => $time_formatted,
                'dotColor' => $color,
            ]
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($events);

$conn->close();
?>