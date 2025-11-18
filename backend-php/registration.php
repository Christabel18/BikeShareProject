<?php
session_start();
include('db_connect.php');

// Generate a unique 6-digit user id
function generateUserId($conn) {
    do {
        $id = rand(100000, 999999);
        $check = $conn->query("SELECT USER_ID FROM USERS WHERE USER_ID = " . intval($id));
    } while ($check && $check->num_rows > 0);

    return $id;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = "SELECT * FROM USERS WHERE EMAIL_ADDRESS='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $error = "Email is already registered.";
    } else {
        // Generate a unique 6-digit user id instead of using auto-increment
        $user_id = generateUserId($conn);

        $stmt = $conn->prepare("INSERT INTO USERS (USER_ID, FIRST_NAME, LAST_NAME, EMAIL_ADDRESS, PASSWORD, REGISTRATION_DATE, ACCOUNT_STATUS) VALUES (?, ?, ?, ?, ?, NOW(), 'ACTIVE')");
        if ($stmt) {
            $stmt->bind_param("issss", $user_id, $first_name, $last_name, $email, $hashed_password);
            if ($stmt->execute()) {
                $_SESSION['email'] = $email;
                $_SESSION['first_name'] = $first_name;
                // Use the generated id for session
                $_SESSION['user_id'] = $user_id;

                $stmt->close();
                header("Location: account_details.php");
                exit();
            } else {
                $error = "Error: " . $stmt->error;
                $stmt->close();
            }
        } else {
            $error = "Error preparing statement: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up | BikeShare</title>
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
    }
    .register-container {
        background-color: #fff;
        padding: 2rem 2.5rem;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        max-width: 400px;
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
    .error {
        color: red;
        margin-bottom: 1rem;
        text-align: center;
    }
    .success {
        color: green;
        margin-bottom: 1rem;
        text-align: center;
    }
  </style>
</head>
<body>
    <div class="register-container">
        <h2 class="text-center">Create Your Account</h2>
        <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" class="form-control" id="first_name" name="first_name" required>
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Next</button>
        </form>
        <p class="text-center mt-3">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>
</body>
</html>
