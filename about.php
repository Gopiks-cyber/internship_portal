<?php
session_start();
include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Include Bootstrap CSS and custom styles -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    .section-title {
      font-size: 2.5rem;
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
    }
    .about-content {
      font-size: 1.1rem;
      line-height: 1.6;
    }
    .card-custom {
      border: none;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
  </style>
</head>
<body>
  <?php include('includes/header.php'); ?>
  <div class="container mt-5">
    <h2 class="section-title">About Us</h2>
    <div class="row">
      <div class="col-md-6">
        <!-- Replace with your own image -->
        <img src="<?php echo BASE_URL; ?>assets/images/about.jpg" alt="About Us" class="img-fluid rounded">
      </div>
      <div class="col-md-6">
        <p class="about-content">
          Welcome to the Internship Portal, your premier destination for connecting talented students with leading companies.
          Our platform bridges the gap between education and industry, offering a seamless experience for finding the perfect internship opportunity.
        </p>
        <p class="about-content">
          Our mission is to empower students with real-world experiences while providing companies with a streamlined way to access top talent.
          We are dedicated to fostering growth, innovation, and success for all our users.
        </p>
      </div>
    </div>
    <div class="row mt-5">
      <div class="col-md-4">
        <div class="card card-custom">
          <div class="card-body text-center">
            <h5 class="card-title">Our Vision</h5>
            <p class="card-text">To revolutionize internship opportunities and create a thriving ecosystem where talent meets opportunity.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card card-custom">
          <div class="card-body text-center">
            <h5 class="card-title">Our Mission</h5>
            <p class="card-text">To connect students with opportunities that accelerate their careers while offering companies access to top-tier talent.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card card-custom">
          <div class="card-body text-center">
            <h5 class="card-title">Our Values</h5>
            <p class="card-text">Integrity, Innovation, and Impact guide everything we do, ensuring a transparent and empowering platform for all.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php include('includes/footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
