<?php
session_start();
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input values
    $company_name = mysqli_real_escape_string($conn, trim($_POST['company_name']));
    $email        = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Check if email already exists
    $checkQuery = "SELECT * FROM users WHERE email='$email'";
    $result     = $conn->query($checkQuery);
    if ($result->num_rows > 0) {
        $error = "Email already registered.";
    } else {
        // Insert company record with role 'company'
        $query = "INSERT INTO users (name, email, password, role) VALUES ('$company_name', '$email', '$password', 'company')";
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
  <title>Company Registration</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Include Bootstrap CSS and custom styles -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    /* Center the registration card */
    .registration-container {
      margin-top: 50px;
      margin-bottom: 50px;
    }
    .registration-card {
      padding: 30px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      border: none;
      border-radius: 10px;
      background: #fff;
    }
    .registration-card h2 {
      text-align: center;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .form-group label {
      font-weight: 600;
    }
    .btn-custom {
      background-color: #007bff;
      border: none;
      color: #fff;
      font-size: 1.1rem;
      padding: 10px 20px;
    }
    .btn-custom:hover {
      background-color: #0056b3;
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
            <h2 class="card-title">Company Registration</h2>
            <?php if (isset($error)) { echo '<div class="alert alert-danger">'.$error.'</div>'; } ?>
            <form action="register.php" method="POST">
              <!-- Company Name -->
              <div class="form-group">
                <label for="company_name">Company Name</label>
                <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Enter your company name" required>
              </div>
              <!-- Company Email -->
              <div class="form-group">
                <label for="email">Company Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Enter your company email" required>
              </div>
              <!-- Password -->
              <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter a secure password" required>
              </div>
              <button type="submit" class="btn btn-custom btn-block">Register</button>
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
