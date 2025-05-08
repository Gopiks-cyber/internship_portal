<?php
session_start();
include('config.php');

// Initialize message variables
$successMessage = "";
$errorMessage = "";

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert the contact message into the database
    $query = "INSERT INTO contact_messages (name, email, subject, message)
              VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($query)) {
        $successMessage = "Thank you for contacting us! We will get back to you soon.";
    } else {
        $errorMessage = "There was an error submitting your message. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Include Bootstrap CSS and custom styles -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    /* Hero Section Styles */
    .contact-hero {
      background: url('<?php echo BASE_URL; ?>assets/images/contact-bg.jpg') center center/cover no-repeat;
      height: 400px;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
    }
    .contact-hero::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
    }
    .contact-hero h1 {
      position: relative;
      z-index: 1;
      font-size: 3rem;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.6);
    }
    /* Contact Form Card Styles */
    .contact-card {
      background: #fff;
      border: none;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      padding: 30px;
      margin-top: -100px;
      border-radius: 10px;
      position: relative;
      z-index: 2;
    }
    .contact-card h3 {
      font-weight: 600;
      margin-bottom: 20px;
    }
    .btn-custom {
      background-color: #007bff;
      color: #fff;
      border: none;
    }
    .btn-custom:hover {
      background-color: #0056b3;
      color: #fff;
    }
  </style>
</head>
<body>
  <?php include('includes/header.php'); ?>

  <!-- Hero Section -->
  <section class="contact-hero">
    <h1>Get in Touch</h1>
  </section>

  <!-- Contact Form Section -->
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="contact-card">
          <h3 class="text-center">Contact Us</h3>
          <?php 
          if ($successMessage) {
              echo '<div class="alert alert-success">' . $successMessage . '</div>';
          }
          if ($errorMessage) {
              echo '<div class="alert alert-danger">' . $errorMessage . '</div>';
          }
          ?>
          <form action="contact.php" method="POST">
            <div class="form-group">
              <label for="name">Your Name</label>
              <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
              <label for="email">Your Email</label>
              <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
              <label for="subject">Subject</label>
              <input type="text" name="subject" id="subject" class="form-control" placeholder="Subject" required>
            </div>
            <div class="form-group">
              <label for="message">Message</label>
              <textarea name="message" id="message" rows="5" class="form-control" placeholder="Your message" required></textarea>
            </div>
            <button type="submit" class="btn btn-custom btn-block">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php include('includes/footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
