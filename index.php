<?php
session_start();
include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Internship Portal - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS, Font Awesome and Custom Styles -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <style>
    /* Global styles */
    body, html {
      margin: 0;
      padding: 0;
      font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
      color: #333;
    }
    /* Hero Section */
    .hero-section {
      background: url('<?php echo BASE_URL; ?>assets/images/hero-bg.jpg') no-repeat center center/cover;
      height: 100vh;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
    }
    .hero-overlay {
      position: absolute;
      top: 0; left: 0;
      right: 0; bottom: 0;
      background: rgba(0,0,0,0.5);
    }
    .hero-content {
      position: relative;
      z-index: 2;
    }
    .hero-content h1 {
      font-size: 4rem;
      font-weight: bold;
    }
    .hero-content p {
      font-size: 1.5rem;
      margin: 20px 0;
    }
    .hero-content .btn-custom {
      font-size: 1.2rem;
      padding: 12px 30px;
    }
    /* Carousel Section */
    .carousel-section {
      padding: 60px 0;
      background: #f8f9fa;
    }
    /* About Section */
    .about-section {
      padding: 60px 0;
    }
    .about-section .section-title {
      font-size: 2.5rem;
      font-weight: bold;
      margin-bottom: 40px;
      text-align: center;
    }
    .about-section p {
      font-size: 1.2rem;
      line-height: 1.6;
    }
    /* Features Section */
    .features-section {
      padding: 60px 0;
      background: #f8f9fa;
    }
    .features-section .section-title {
      margin-bottom: 40px;
      text-align: center;
    }
    .feature-card {
      border: none;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border-radius: 10px;
      padding: 30px;
      transition: transform 0.3s;
      background: #fff;
      margin-bottom: 30px;
    }
    .feature-card:hover {
      transform: translateY(-5px);
    }
    .feature-icon {
      font-size: 3rem;
      color: #007bff;
      margin-bottom: 20px;
    }
    .feature-title {
      font-size: 1.5rem;
      margin-bottom: 10px;
    }
    /* Call to Action Section */
    .cta-section {
      padding: 60px 0;
      background: linear-gradient(135deg, #007bff, #0056b3);
      color: #fff;
      text-align: center;
    }
    .cta-section h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }
    .cta-section p {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }
    .cta-section .btn-custom {
      font-size: 1.2rem;
      padding: 12px 30px;
    }
    /* Footer */
    footer {
      background: #343a40;
      color: #fff;
      padding: 20px 0;
      text-align: center;
    }
  </style>
</head>
<body>
  <?php include('includes/header.php'); ?>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1>Discover Your Future</h1>
      <p>Your journey to a rewarding internship starts here.</p>
      <a href="<?php echo BASE_URL; ?>student/register.php" class="btn btn-custom btn-primary">Get Started</a>
    </div>
  </section>

  <!-- Carousel Section -->
  <section class="carousel-section">
    <div class="container">
      <h2 class="section-title text-center">Featured Internships</h2>
      <div id="internshipCarousel" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
          <li data-target="#internshipCarousel" data-slide-to="0" class="active"></li>
          <li data-target="#internshipCarousel" data-slide-to="1"></li>
          <li data-target="#internshipCarousel" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="<?php echo BASE_URL; ?>assets/images/slide1.jpg" class="d-block w-100" alt="Internship 1" style="height:400px; object-fit:cover;">
            <div class="carousel-caption d-none d-md-block">
              <h5>Internship in Tech</h5>
              <p>Innovate with industry leaders in technology.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="<?php echo BASE_URL; ?>assets/images/slide2.jpg" class="d-block w-100" alt="Internship 2" style="height:400px; object-fit:cover;">
            <div class="carousel-caption d-none d-md-block">
              <h5>Marketing Internship</h5>
              <p>Join a creative team and shape the future of marketing.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="<?php echo BASE_URL; ?>assets/images/slide3.jpg" class="d-block w-100" alt="Internship 3" style="height:400px; object-fit:cover;">
            <div class="carousel-caption d-none d-md-block">
              <h5>Finance Internship</h5>
              <p>Gain hands-on experience in the world of finance.</p>
            </div>
          </div>
        </div>
        <a class="carousel-control-prev" href="#internshipCarousel" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#internshipCarousel" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="about-section">
    <div class="container">
      <h2 class="section-title text-center">About Internship Portal</h2>
      <div class="row">
        <div class="col-md-6">
          <img src="<?php echo BASE_URL; ?>assets/images/about.jpg" alt="About Us" class="img-fluid rounded">
        </div>
        <div class="col-md-6">
          <p>
            Internship Portal is dedicated to bridging the gap between education and industry.
            We connect ambitious students with leading companies offering valuable internship opportunities.
          </p>
          <p>
            Our platform streamlines the application process, making it easy for students to launch their careers and for companies to discover top talent.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features-section">
    <div class="container">
      <h2 class="section-title text-center">Our Features</h2>
      <div class="row">
        <div class="col-md-4">
          <div class="card feature-card text-center">
            <div class="card-body">
              <i class="feature-icon fas fa-user-plus"></i>
              <h5 class="feature-title">Easy Registration</h5>
              <p>Sign up quickly and begin your journey with us.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card text-center">
            <div class="card-body">
              <i class="feature-icon fas fa-search"></i>
              <h5 class="feature-title">Advanced Search</h5>
              <p>Find internships or candidates using powerful search tools.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card text-center">
            <div class="card-body">
              <i class="feature-icon fas fa-briefcase"></i>
              <h5 class="feature-title">Profile Management</h5>
              <p>Manage your profile and track your applications with ease.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Call to Action Section -->
  <section class="cta-section">
    <div class="container">
      <h2>Ready to Get Started?</h2>
      <p>Join us today and take the first step toward a brighter future.</p>
      <a href="<?php echo BASE_URL; ?>student/register.php" class="btn btn-custom btn-primary mr-2">Register as Student</a>
      <a href="<?php echo BASE_URL; ?>company/register.php" class="btn btn-custom btn-secondary ml-2">Register as Company</a>
    </div>
  </section>

  <?php include('includes/footer.php'); ?>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
