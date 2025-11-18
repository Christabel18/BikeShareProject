<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BikeShare Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
    }

    .navbar {
      background-color: #0d6efd;
    }

    .navbar-brand {
      color: white !important;
      font-weight: 600;
    }

    .dashboard-header {
      text-align: center;
      margin: 3rem 0;
    }

    .dashboard-header h2 {
      font-weight: 700;
      color: #0d6efd;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card i {
      font-size: 3rem;
      color: #0d6efd;
      margin-bottom: 1rem;
    }

    footer {
      background-color: #0d6efd;
      color: white;
      text-align: center;
      padding: 1rem;
      margin-top: 4rem;
    }
  </style>
</head>
<body>

  <nav class="navbar">
    <div class="container d-flex justify-content-between">
      <a class="navbar-brand" href="#">BikeShare</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </nav>

  <div class="dashboard-header">
    <h2>Welcome, <?php echo $_SESSION['first_name']; ?>!</h2>
    <p>Select an option below to get started.</p>
  </div>

  <div class="container">
    <div class="row g-4 justify-content-center">
      <div class="col-md-4">
        <div class="card p-4 text-center">
          <i class="bi bi-bicycle"></i>
          <h5>Reserve a Bike</h5>
          <p>Find and reserve a bike near your preferred station.</p>
          <a href="reserve_bike.php" class="btn btn-primary">Reserve Now</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4 text-center">
          <i class="bi bi-clock-history"></i>
          <h5>View Ride History</h5>
          <p>Check your past rides, distances, and total usage.</p>
          <a href="#" class="btn btn-outline-primary">View History</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4 text-center">
          <i class="bi bi-person-circle"></i>
          <h5>Manage Account</h5>
          <p>Update membership type, payment methods, or profile info.</p>
          <a href="#" class="btn btn-outline-primary">Manage Account</a>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 BikeShare. All Rights Reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
