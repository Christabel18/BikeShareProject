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
    $sql = "SELECT r.RESERVATION_ID, r.RESERVATION_START, r.DURATION_HOURS, r.PAYMENT_METHOD, r.DISCOUNT_CODE, s.STATION_NAME, b.TYPE_NAME, r.BIKE_TYPE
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
        $error = 'Reservation not found or you do not have permission to pay for it.';
    }
    $stmt->close();
}

// Demo Pricing rules
function calculate_price($type_name, $duration_hours) {
    $rates = [
        'REGULAR' => 2.00,
        'ELECTRIC' => 4.00,
        'TANDEM' => 3.50,
        'STANDARD' => 2.00,
    ];
    $type = strtoupper($type_name ?: 'STANDARD');
    $rate = $rates[$type] ?? 2.00;
    return round($rate * max(1, intval($duration_hours)), 2);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $reservation) {
    $payment_method = $_POST['payment_method'] ?? '';
    $card_number = $_POST['card_number'] ?? '';
    $discount_code = $reservation['DISCOUNT_CODE'] ?? '';

    // Calculate amounts
    $amount = calculate_price($reservation['TYPE_NAME'] ?? $reservation['BIKE_TYPE'], $reservation['DURATION_HOURS']);
    $tax = round($amount * 0.07, 2);
    $total = round($amount + $tax, 2);

    // Save transaction
    $card_last4 = null;
    if (!empty($card_number)) {
        $card_last4 = substr(preg_replace('/\D/', '', $card_number), -4);
    }

    $stmt = $conn->prepare("INSERT INTO TRANSACTIONS (USER_ID, PAYMENT_DATE, PAYMENT_AMOUNT, CARD_LAST4DIGITS, TRANSACTION_STATUS_ID, DISCOUNT_CODE_USED, TAX_AMOUNT, TOTAL_AMOUNT) VALUES (?, NOW(), ?, ?, 1, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param('idssdd', $user_id, $amount, $card_last4, $discount_code, $tax, $total);
        if ($stmt->execute()) {
            $transaction_id = $stmt->insert_id;
            $stmt->close();

            // Update the reservation's payment method
            $upd = $conn->prepare("UPDATE RESERVATIONS SET PAYMENT_METHOD = ? WHERE RESERVATION_ID = ? AND USER_ID = ?");
            if ($upd) {
                $upd->bind_param('sii', $payment_method, $reservation_id, $user_id);
                $upd->execute();
                $upd->close();
            }

            // Redirect to confirmation page
            header('Location: reservation_confirmation.php?reservation_id=' . $reservation_id);
            exit();
        } else {
            $error = 'Payment failed: ' . $stmt->error;
            $stmt->close();
        }
    } else {
        $error = 'Unable to create transaction: ' . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Complete Payment | BikeShare</title>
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
    .pay-container {
      background-color: #fff;
      padding: 2rem 2.5rem;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      max-width: 600px;
      width: 100%;
    }
  </style>
</head>
<body>
  <div class="pay-container">
    <h2 class="text-center">Complete Payment</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($reservation):
        $amount = calculate_price($reservation['TYPE_NAME'] ?? $reservation['BIKE_TYPE'], $reservation['DURATION_HOURS']);
        $tax = round($amount * 0.07, 2);
        $total = round($amount + $tax, 2);
    ?>
        <div class="mb-3">
            <p><strong>Reservation ID:</strong> <?= htmlspecialchars($reservation['RESERVATION_ID']) ?></p>
            <p><strong>Station:</strong> <?= htmlspecialchars($reservation['STATION_NAME']) ?></p>
            <p><strong>Start:</strong> <?= htmlspecialchars($reservation['RESERVATION_START']) ?></p>
            <p><strong>Duration:</strong> <?= htmlspecialchars($reservation['DURATION_HOURS']) ?> hours</p>
            <p><strong>Amount:</strong> $<?= number_format($amount, 2) ?></p>
            <p><strong>Tax (7%):</strong> $<?= number_format($tax, 2) ?></p>
            <p><strong>Total:</strong> $<?= number_format($total, 2) ?></p>
        </div>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Payment Method</label>
                <select class="form-select" name="payment_method" required>
                    <option value="CARD">Credit/Debit Card</option>
                    <option value="WALLET">Wallet</option>
                    <option value="CASH">Cash at Station</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Card Number (if using card)</label>
                <input type="text" class="form-control" name="card_number" placeholder="xxxx-xxxx-xxxx-1234">
            </div>
            <button type="submit" class="btn btn-primary">Pay $<?= number_format($total, 2) ?></button>
            <a href="front_page.php" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    <?php else: ?>
        <div class="text-center">
            <a href="front_page.php" class="btn btn-outline-primary">Return Home</a>
        </div>
    <?php endif; ?>
  </div>
</body>
</html>
