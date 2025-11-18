<?php
// Start the session
session_start();

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Include database connection
include('db_connect.php');

// Fetch stations from the database, allows drop down to be updated more easily by admin
$stations = [];
$station_query = "SELECT STATION_ID, STATION_NAME FROM STATIONS WHERE STATUS = 'ACTIVE'";
$result = $conn->query($station_query);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $stations[] = $row;
    }
}

// Fetch Bike types from the database
$bike_types = [];
$bike_query = "SELECT TYPE_ID, TYPE_NAME FROM BIKE_TYPES";
$result_bike = $conn->query($bike_query);
if ($result_bike && $result_bike->num_rows > 0) {
    while ($row = $result_bike->fetch_assoc()) {
        $bike_types[] = $row;
    }
}

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $station = $_POST['station'] ?? '';
    $bike_type = $_POST['bikeType'] ?? '';
    $reservation_time = $_POST['reservationTime'] ?? '';
    $duration = $_POST['duration'] ?? '';
    $payment_method = $_POST['paymentMethod'] ?? '';
    $discount_code = $_POST['discountCode'] ?? '';

    // Basic validation
    if ($station && $bike_type && $reservation_time && $duration && $payment_method) {

        // Check if user already has a conflicting reservation
        $reservation_end_time = date('Y-m-d H:i:s', strtotime("$reservation_time +$duration hours"));

        $check_sql = "SELECT * FROM RESERVATIONS 
                      WHERE USER_ID = ? 
                      AND RESERVATION_START < ? 
                      AND DATE_ADD(RESERVATION_START, INTERVAL DURATION_HOURS HOUR) > ?";
        $stmt_check = $conn->prepare($check_sql);
        $stmt_check->bind_param("iss", $user_id, $reservation_end_time, $reservation_time);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $error = "You already have a reservation that overlaps with this time.";
        } else {
            // Insert new reservation
            $stmt = $conn->prepare("INSERT INTO RESERVATIONS (USER_ID, STATION, BIKE_TYPE, RESERVATION_START, DURATION_HOURS, PAYMENT_METHOD, DISCOUNT_CODE) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssiss", $user_id, $station, $bike_type, $reservation_time, $duration, $payment_method, $discount_code);

            if ($stmt->execute()) {
                // On success, redirect to payment/transaction page with reservation id
                $reservation_id = $conn->insert_id;
                $_SESSION['reservation_id'] = $reservation_id;
                header("Location: transaction.php?reservation_id=$reservation_id");
                exit();
            } else {
                $error = "Error making reservation: " . $conn->error;
            }

            $stmt->close();
        }

        $stmt_check->close();

    } else {
        $error = "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reserve a Bike | Bike Sharing System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(rgba(13,110,253,0.8), rgba(13,110,253,0.8)),
                    url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQYffmJg6UJn8rG94GJHDjQR6qpkLl_RsX8rQ&s') 
                    no-repeat center center/cover;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .reserve-container {
      background-color: #fff;
      padding: 2rem 2.5rem;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      max-width: 600px;
      width: 100%;
    }
    h2 {
      text-align: center;
      color: #0d6efd;
      margin-bottom: 1.5rem;
      font-weight: 600;
    }
    .btn-primary {
      width: 100%;
      font-size: 1.1rem;
      font-weight: 500;
      border-radius: 10px;
      padding: 0.6rem;
    }
    .form-label {
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="reserve-container">
  <h2>Reserve Your Bike</h2>

  <?php if($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
  <?php endif; ?>

  <?php if($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST" action="reserve_bike.php">
    <div class="mb-3">
        <label for="station" class="form-label">Select Station</label>
        <select class="form-select" id="station" name="station" required>
            <option value="">-- Choose Station --</option>
            <?php foreach($stations as $s): ?>
                <option value="<?= $s['STATION_ID'] ?>"><?= htmlspecialchars($s['STATION_NAME']) ?></option>
            <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
        <label for="bikeType" class="form-label">Bike Type</label>
        <select class="form-select" id="bikeType" name="bikeType" required>
            <option value="">-- Choose Bike Type --</option>
            <?php foreach($bike_types as $b): ?>
                <option value="<?= $b['TYPE_ID'] ?>"><?= htmlspecialchars($b['TYPE_NAME']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
      <label for="reservationTime" class="form-label">Reservation Start Time</label>
      <input type="datetime-local" class="form-control" id="reservationTime" name="reservationTime" required>
    </div>

    <div class="mb-3">
      <label for="duration" class="form-label">Expected Duration (hours)</label>
      <input type="number" class="form-control" id="duration" name="duration" placeholder="e.g., 2" min="1" required>
    </div>

    <div class="mb-3">
      <label for="paymentMethod" class="form-label">Payment Method</label>
      <select class="form-select" id="paymentMethod" name="paymentMethod" required>
        <option value="">-- Select Payment Method --</option>
        <option value="CARD">Credit/Debit Card</option>
        <option value="WALLET">Wallet</option>
        <option value="CASH">Cash at Station</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="discountCode" class="form-label">Discount Code (optional)</label>
      <input type="text" class="form-control" id="discountCode" name="discountCode" placeholder="Enter discount code if any">
    </div>

    <button type="submit" class="btn btn-primary">Confirm Reservation</button>
  </form>

  <div class="text-center mt-3">
    <small class="text-muted">You will receive a confirmation email after booking.</small>
  </div>
</div>

</body>
</html>
