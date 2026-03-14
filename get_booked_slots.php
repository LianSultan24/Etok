<?php
/**
 * Get Booked Time Slots API
 * File: get_booked_slots.php
 *
 * ✅ FIX: MySQL TIME column drops AM/PM — "4:00 PM" stored as "04:00:00"
 *   Store hours 8AM–6PM only, so hours 01–05 in DB = PM times
 */

require_once 'config.php';

$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'GET') {
    jsonResponse(false, null, 'Only GET method is allowed');
    exit;
}

$date = isset($_GET['date']) ? trim($_GET['date']) : null;

if (!$date) {
    jsonResponse(false, null, 'Date is required');
    exit;
}

$date = $conn->real_escape_string($date);

$sql = "SELECT Appointment_time 
        FROM appointment_tb 
        WHERE Appointment_date = '$date' 
        AND LOWER(Status) NOT IN ('cancelled', 'completed', 'declined')";

$result = $conn->query($sql);

if ($result) {
    $bookedSlots = [];

    while ($row = $result->fetch_assoc()) {
        $raw = trim($row['Appointment_time']);

        // CASE 1: Already 12hr string — "1:00 PM", "9:00 AM" (VARCHAR column)
        if (preg_match('/^\d{1,2}:\d{2}\s*(AM|PM)$/i', $raw)) {
            $normalized = preg_replace('/\s*(AM|PM)$/i', ' $1', $raw);
            $bookedSlots[] = strtoupper(trim($normalized));
            continue;
        }

        // CASE 2: MySQL TIME column — "04:00:00", "09:00:00"
        // Problem: MySQL TIME drops AM/PM info
        //   "4:00 PM" → "04:00:00" (looks like 4 AM!)
        //   "1:00 PM" → "01:00:00" (looks like 1 AM!)
        // Fix: store hours are 8AM-6PM only
        //   hours 1-5 in DB = must be PM (1PM-5PM)
        //   hours 8-11 in DB = AM (8AM-11AM)
        $time = DateTime::createFromFormat('H:i:s', $raw)
             ?: DateTime::createFromFormat('H:i',   $raw);

        if ($time) {
            $hour = (int) $time->format('G');
            // Hours 1-5 must be PM since store opens at 8AM
            if ($hour >= 1 && $hour <= 5) {
                $time->setTime($hour + 12, (int) $time->format('i'), 0);
            }
            $bookedSlots[] = $time->format('g:i A');
        }
    }

    jsonResponse(true, $bookedSlots, 'Success');
} else {
    jsonResponse(false, null, 'Error: ' . $conn->error);
}

$conn->close();
?>