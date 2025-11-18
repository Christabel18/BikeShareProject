<?php
session_start();
include('db_connect.php');

// Make sure the user came from registration.php
if (!isset($_SESSION['user_id'])) {
    header("Location: registration.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $zip = mysqli_real_escape_string($conn, $_POST['zip']);
    $membership = mysqli_real_escape_string($conn, $_POST['membership']);
    $payment = mysqli_real_escape_string($conn, $_POST['payment']);

    // Update the USERS table
    $sql_user = "UPDATE USERS 
                 SET DATE_OF_BIRTH='$dob', GENDER='$gender', PHONE_NUMBER='$phone' 
                 WHERE USER_ID=$user_id";

    // Insert into USER_ADDRESS table
    $sql_address = "INSERT INTO USER_ADDRESS (USER_ID, HOME_ADDRESS, CITY, STATE, ZIP_CODE)
                    VALUES ('$user_id', '$address', '$city', '$state', '$zip')";

    // Insert into MEMBERSHIP table 
    $sql_membership = "INSERT INTO MEMBERSHIP (USER_ID, MEMBERSHIP_TYPE)
                       VALUES ('$user_id', '$membership')";

    // Insert into USER_PAYMENT_METHOD table
    $sql_user_payment_method = "INSERT INTO USER_PAYMENT_METHOD(USER_ID, PAYMENT_METHOD)
                                VALUES('$user_id', '$payment')";

    if (mysqli_query($conn, $sql_user) && mysqli_query($conn, $sql_address) && mysqli_query($conn, $sql_membership)) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Account Details | BikeShare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background: linear-gradient(rgba(13,110,253,0.8), rgba(13,110,253,0.8)),
                    url('https://images.pexels.com/photos/5807529/pexels-photo-5807529.jpeg')
                    no-repeat center center/cover;
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
    }
    .details-container {
        background-color: #fff;
        padding: 2rem 2.5rem;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        max-width: 700px;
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
        font-size: 1.05rem;
        font-weight: 500;
        border-radius: 10px;
        padding: 0.6rem;
    }
    .form-label { font-weight: 500; }
    .alert { text-align: center; }
  </style>
</head>
<body>
<div class="details-container">
    <h2 class="text-center">Complete Your Profile</h2>
    <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Date of Birth</label>
                <input type="date" class="form-control" name="dob" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Gender</label>
                <select class="form-select" name="gender" required>
                    <option value="" disabled selected>Select...</option>
                    <option value="MALE">Male</option>
                    <option value="FEMALE">Female</option>
                    <option value="OTHER">Other</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="tel" class="form-control" name="phone" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" class="form-control" name="address" required>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" class="form-control" name="city" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">State</label>
                <input type="text" class="form-control" name="state" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Zip</label>
                <input type="text" class="form-control" name="zip" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Membership Type</label>
                <select class="form-select" name="membership" required>
                    <option value="" disabled selected>Select...</option>
                    <option value="STANDARD">Standard</option>
                    <option value="PREMIUM">Premium</option>
                    <option value="STUDENT">Student</option>
                    <option value="OTHER">Other</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Payment Method</label>
                <select class="form-select" name="payment" required>
                    <option value="" disabled selected>Select...</option>
                    <option value="CREDIT CARD">Credit Card</option>
                    <option value="PAYPAL">PayPal</option>
                    <option value="CASH">Cash</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Complete Registration</button>
    </form>
</div>
</body>
</html>
