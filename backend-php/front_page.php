<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BikeShare | Ride Green, Ride Smart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }

    .navbar {
      background-color: #0d6efd;
    }

    .navbar-brand, .nav-link {
      color: white !important;
    }

    .hero {
      background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                  url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQXxfqiAmi3dPfqeadZQg8eYnbwdRfEFCp5DQ&s') no-repeat center center/cover;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      text-align: center;
      padding: 0 1rem;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 1rem;
    }

    .hero p {
      font-size: 1.2rem;
      max-width: 600px;
      margin-bottom: 2rem;
    }

    .btn-signup, .btn-login {
      border: none;
      font-weight: 600;
      padding: 0.75rem 1.5rem;
      border-radius: 8px;
      margin: 0.5rem;
      transition: 0.3s ease;
    }

    .btn-signup {
      background-color: #ffc107;
      color: #000;
    }

    .btn-signup:hover {
      background-color: #ffca2c;
    }

    .btn-login {
      background-color: #0d6efd;
      color: white;
      border: 2px solid white;
    }

    .btn-login:hover {
      background-color: #084298;
    }

    .features {
      padding: 4rem 2rem;
      background-color: #f8f9fa;
    }

    .feature-box {
      text-align: center;
      padding: 2rem 1rem;
    }

    .feature-box i {
      font-size: 3rem;
      color: #0d6efd;
      margin-bottom: 1rem;
    }

    footer {
      background-color: #0d6efd;
      color: white;
      text-align: center;
      padding: 1rem 0;
      margin-top: 3rem;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="#">BikeShare</a>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="#">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Pricing</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Ride. Explore. Repeat.</h1>
    <p>Join our community of eco-friendly riders and enjoy flexible, affordable, and sustainable transportation across the city.</p>
    <div>
      <a href="Registration.php" class="btn btn-signup">Sign Up</a>
      <a href="login.php" class="btn btn-login">Login</a>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features">
    <div class="container">
      <div class="row">
        <div class="col-md-4 feature-box">
          <i class="bi bi-bicycle"></i>
          <h5>Easy Access</h5>
          <p>Find and unlock a bike near you within seconds using our intuitive app.</p>
        </div>
        <div class="col-md-4 feature-box">
          <i class="bi bi-geo-alt-fill"></i>
          <h5>Multiple Stations</h5>
          <p>Dock or reserve bikes at any of our well-placed city locations.</p>
        </div>
        <div class="col-md-4 feature-box">
          <i class="bi bi-credit-card"></i>
          <h5>Flexible Payments</h5>
          <p>Pay per ride or choose a membership that fits your lifestyle.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 BikeShare. All Rights Reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.js"></script>
</body>
</html>