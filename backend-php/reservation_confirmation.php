<?php
session_start();
include('db_connect.php');

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$reservation_id = isset($_GET['reservation_id']) ? intval($_GET['reservation_id']) : 0;

$error = '';
$reservation = null;

if ($reservation_id <= 0) {
    $error = 'Invalid reservation id.';
} else {
    $sql = "SELECT r.RESERVATION_ID, r.RESERVATION_START, r.DURATION_HOURS, r.PAYMENT_METHOD, r.DISCOUNT_CODE, s.STATION_NAME, b.TYPE_NAME
            FROM RESERVATIONS r
            LEFT JOIN STATIONS s ON r.STATION = s.STATION_ID
            LEFT JOIN BIKE_TYPES b ON r.BIKE_TYPE = b.TYPE_ID
            WHERE r.RESERVATION_ID = ? AND r.USER_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $reservation_id, $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $reservation = $res->fetch_assoc();
    } else {
        $error = 'Reservation not found or you do not have permission to view it.';
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reservation Confirmation | BikeShare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(rgba(13,110,253,0.8), rgba(13,110,253,0.8)),
                    url('https://images.pexels.com/photos/5807529/pexels-photo-5807529.jpeg') no-repeat center center/cover;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }
    .confirm-container {
      background-color: #fff;
      padding: 2rem 2.5rem;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      max-width: 700px;
      width: 100%;
    }
    h2 { text-align: center; color: #0d6efd; margin-bottom: 1rem; font-weight: 600; }
    .btn-primary { width: 100%; }
  </style>
</head>
<body>
  <div class="confirm-container">
    <h2>Reservation Confirmation</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <div class="text-center mt-3">
            <a href="front_page.php" class="btn btn-outline-primary">Return Home</a>
        </div>
    <?php else: ?>
        <div class="mb-3">
            <p><strong>Reservation ID:</strong> <?= htmlspecialchars($reservation['RESERVATION_ID']) ?></p>
            <p><strong>Station:</strong> <?= htmlspecialchars($reservation['STATION_NAME']) ?></p>
            <p><strong>Bike Type:</strong> <?= htmlspecialchars($reservation['TYPE_NAME']) ?></p>
            <p><strong>Start:</strong> <?= htmlspecialchars($reservation['RESERVATION_START']) ?></p>
            <p><strong>Duration (hours):</strong> <?= htmlspecialchars($reservation['DURATION_HOURS']) ?></p>
            <p><strong>Payment Method:</strong> <?= htmlspecialchars($reservation['PAYMENT_METHOD']) ?></p>
            <?php if (!empty($reservation['DISCOUNT_CODE'])): ?>
                <p><strong>Discount Code:</strong> <?= htmlspecialchars($reservation['DISCOUNT_CODE']) ?></p>
            <?php endif; ?>
        </div>

        <div class="d-grid gap-2">
            <a href="download_reservation.php?reservation_id=<?= intval($reservation['RESERVATION_ID']) ?>" class="btn btn-primary">Download Reservation Details</a>
            <a href="dashboard.php" class="btn btn-outline-primary">Return to Home</a>
        </div>
    <?php endif; ?>
  </div>
</body>
</html>
