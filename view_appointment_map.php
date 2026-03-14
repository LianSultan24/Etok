<?php
require_once 'config.php';
$conn = getDBConnection();

$appointmentId = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT Location, Latitude, Longitude FROM appointment_tb WHERE Appointment_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $appointmentId);
$stmt->execute();
$result = $stmt->get_result();
$appointment = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Location</title>
    <style>
        #map { height: 500px; width: 100%; }
        .info { padding: 20px; background: #f5f5f5; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="info">
        <h3>📍 Customer Location</h3>
        <p><strong>Address:</strong> <?= htmlspecialchars($appointment['Location']) ?></p>
    </div>
    
    <div id="map"></div>

    <script>
        const lat = <?= $appointment['Latitude'] ?? 8.4542 ?>;
        const lng = <?= $appointment['Longitude'] ?? 124.6319 ?>;

        const map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: lat, lng: lng },
            zoom: 17
        });

        // Red pin marker
        new google.maps.marker.AdvancedMarkerElement({
            map: map,
            position: { lat: lat, lng: lng },
        });
    </script>
</body>
</html>
