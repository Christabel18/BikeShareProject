<?php
session_start();
include('db_connect.php'); // Make sure this file connects to BIKESHARE_DB

// Initialize variables
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Fetch the user by email
    $stmt = $conn->prepare("SELECT USER_ID, FIRST_NAME, PASSWORD FROM USERS WHERE EMAIL_ADDRESS = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify the submitted password against the hashed password in the DB
            if (password_verify($password, $user['PASSWORD'])) {
                // Successful login
                $_SESSION['email'] = $email;
                $_SESSION['user_id'] = $user['USER_ID'];
                $_SESSION['first_name'] = $user['FIRST_NAME'];
                $stmt->close();
                header("Location: dashboard.php");
                exit();
            } else {
                // Fallback: if the DB currently contains a plaintext password,
                // allow login and immediately hash & update the stored password.
                // A plain text password is possible for user data manually input into the DB.
                if ($user['PASSWORD'] === $password) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $upd = $conn->prepare("UPDATE USERS SET PASSWORD = ? WHERE USER_ID = ?");
                    if ($upd) {
                        $upd->bind_param("si", $newHash, $user['USER_ID']);
                        $upd->execute();
                        $upd->close();
                    }

                    // Treat as successful login after fallback and update
                    $_SESSION['email'] = $email;
                    $_SESSION['user_id'] = $user['USER_ID'];
                    $_SESSION['first_name'] = $user['FIRST_NAME'];
                    $stmt->close();
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $error = "Incorrect password.";
                }
            }
        } else {
            $error = "No account found with that email.";
        }

        $stmt->close();
    } else {
        $error = "Database error: failed to prepare statement.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BikeShare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(13,110,253,0.8), rgba(13,110,253,0.8)),
                    url('https://cdn01.bcycle.com/libraries/images/default-source/default-library/emily-parking-bike-(2).jpeg?sfvrsn=87112cc5_0') 
                    no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-container {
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
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login to BikeShare</h2>
        <?php if($error) { echo "<div class='error'>$error</div>"; } ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" required placeholder="Enter your email">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="Enter your password">
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        <p class="text-center mt-3">
            Don't have an account? <a href="Registration.php">Sign Up</a>
        </p>
    </div>
</body>
</html>
