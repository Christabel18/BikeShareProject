<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$reservation_id = isset($_GET['reservation_id']) ? intval($_GET['reservation_id']) : 0;

if ($reservation_id <= 0) {
    die('Invalid reservation id');
}

$sql = "SELECT r.RESERVATION_ID, r.RESERVATION_START, r.DURATION_HOURS, r.PAYMENT_METHOD, r.DISCOUNT_CODE, s.STATION_NAME, b.TYPE_NAME
        FROM RESERVATIONS r
        LEFT JOIN STATIONS s ON r.STATION = s.STATION_ID
        LEFT JOIN BIKE_TYPES b ON r.BIKE_TYPE = b.TYPE_ID
        WHERE r.RESERVATION_ID = ? AND r.USER_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ii', $reservation_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
    $stmt->close();
    die('Reservation not found or access denied.');
}

$reservation = $res->fetch_assoc();
$stmt->close();

$filename = 'reservation_' . $reservation_id . '.txt';
$content = "Reservation Details\n";
$content .= "Reservation ID: " . $reservation['RESERVATION_ID'] . "\n";
$content .= "Station: " . $reservation['STATION_NAME'] . "\n";
$content .= "Bike Type: " . $reservation['TYPE_NAME'] . "\n";
$content .= "Start: " . $reservation['RESERVATION_START'] . "\n";
$content .= "Duration (hours): " . $reservation['DURATION_HOURS'] . "\n";
$content .= "Payment Method: " . $reservation['PAYMENT_METHOD'] . "\n";
if (!empty($reservation['DISCOUNT_CODE'])) {
    $content .= "Discount Code: " . $reservation['DISCOUNT_CODE'] . "\n";
}

header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . strlen($content));

echo $content;
exit();

?>
