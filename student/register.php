<?php
session_start();
require_once __DIR__ . '/../config.php';

// Make sure your "users" table has these columns: dob, gender, address, area_of_interest, phone.

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input values
    $name     = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $dob      = mysqli_real_escape_string($conn, trim($_POST['dob']));
    $gender   = mysqli_real_escape_string($conn, trim($_POST['gender']));
    $address  = mysqli_real_escape_string($conn, trim($_POST['address']));
    $interest = mysqli_real_escape_string($conn, trim($_POST['interest']));
    $phone    = mysqli_real_escape_string($conn, trim($_POST['phone']));

    // Initialize error variable
    $error = "";

    // Validate full name: only letters and spaces
    if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $error = "Full Name should contain only letters and spaces.";
    }
    // Validate phone number: exactly 10 digits
    if (!preg_match("/^\d{10}$/", $phone)) {
        $error = "Phone Number must be exactly 10 digits.";
    }
    
    // Check if email already exists
    $checkQuery = "SELECT * FROM users WHERE email='$email'";
    $result     = $conn->query($checkQuery);
    if ($result->num_rows > 0) {
        $error = "Email already registered.";
    }

    // If no error, proceed with insertion
    if (empty($error)) {
        $query = "INSERT INTO users (name, email, password, role, dob, gender, address, area_of_interest, phone)
                  VALUES ('$name', '$email', '$password', 'student', '$dob', '$gender', '$address', '$interest', '$phone')";
        if ($conn->query($query)) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Registration</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Include your custom CSS and Bootstrap CSS -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    /* Optional custom styling for a more professional look */
    .registration-container {
      margin-top: 50px;
      margin-bottom: 50px;
    }
    .registration-card {
      padding: 30px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      border: none;
      border-radius: 10px;
    }
    .registration-card h2 {
      font-weight: 600;
      margin-bottom: 20px;
      text-align: center;
    }
    .form-group label {
      font-weight: 600;
    }
  </style>
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container registration-container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card registration-card">
          <div class="card-body">
            <h2 class="card-title">Student Registration</h2>
            <?php if (isset($error) && !empty($error)) { echo '<div class="alert alert-danger">'.$error.'</div>'; } ?>
            <form action="register.php" method="POST">
              <!-- Full Name -->
              <div class="form-group">
                <label for="name">Full Name</label>
                <!-- Pattern allows only letters and spaces -->
                <input type="text" name="name" id="name" class="form-control" placeholder="Enter your full name" pattern="[A-Za-z ]+" title="Only letters and spaces are allowed" required>
              </div>
              <!-- Email Address -->
              <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email address" required>
              </div>
              <!-- Password -->
              <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter a secure password" required>
              </div>
              <!-- Date of Birth -->
              <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" name="dob" id="dob" class="form-control" required>
              </div>
              <!-- Gender Field (Placed under Date of Birth) -->
              <div class="form-group">
                <label for="gender">Gender</label>
                <select name="gender" id="gender" class="form-control" required>
                  <option value="">Select your gender</option>
                  <option value="male">Male</option>
                  <option value="female">Female</option>
                  <option value="other">Other</option>
                </select>
              </div>
              <!-- Residential Address -->
              <div class="form-group">
                <label for="address">Residential Address</label>
                <textarea name="address" id="address" rows="2" class="form-control" placeholder="Enter your address" required></textarea>
              </div>
              <!-- Area of Interest as a Dropdown -->
              <div class="form-group">
                <label for="interest">Area of Interest</label>
                <select name="interest" id="interest" class="form-control" required>
                  <option value="">Select your area of interest</option>
                  <option value="Computer Science">Computer Science</option>
                  <option value="Marketing">Marketing</option>
                  <option value="Finance">Finance</option>
                  <option value="Engineering">Engineering</option>
                  <option value="Arts">Arts</option>
                  <option value="Other">Other</option>
                </select>
              </div>
              <!-- Phone Number -->
              <div class="form-group">
                <label for="phone">Phone Number</label>
                <!-- Pattern allows exactly 10 digits -->
                <input type="tel" name="phone" id="phone" class="form-control" placeholder="Enter your phone number" pattern="^\d{10}$" title="Phone number must be exactly 10 digits" required>
              </div>
              <button type="submit" class="btn btn-success btn-block">Register</button>
            </form>
            <p class="mt-3 text-center">Already registered? <a href="login.php">Login here</a>.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php include(__DIR__ . '/../includes/footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
