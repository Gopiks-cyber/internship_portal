<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'company') {
    header("Location: " . BASE_URL . "company/login.php");
    exit();
}
require_once __DIR__ . '/../config.php';

$user_id = $_SESSION['user_id'];
// Retrieve company details
$query = "SELECT * FROM users WHERE id='$user_id'";
$result = $conn->query($query);
$user = $result->fetch_assoc();

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs
    $name        = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $address     = mysqli_real_escape_string($conn, trim($_POST['address']));
    $phone       = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $website     = mysqli_real_escape_string($conn, trim($_POST['website']));
    
    $updateQuery = "UPDATE users SET 
                      name='$name', 
                      description='$description',
                      address='$address',
                      phone='$phone',
                      website='$website'
                    WHERE id='$user_id'";
    if ($conn->query($updateQuery)) {
        $success = "Profile updated successfully.";
        // Refresh data
        $query = "SELECT * FROM users WHERE id='$user_id'";
        $result = $conn->query($query);
        $user = $result->fetch_assoc();
    } else {
        $error = "Error updating profile. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Company Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS and Custom Styles -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    .profile-container {
      margin-top: 50px;
      margin-bottom: 50px;
    }
    .profile-card {
      padding: 30px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      border: none;
      border-radius: 10px;
      background: #fff;
    }
    .profile-card h2 {
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
    }
    .form-group label {
      font-weight: 600;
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
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container profile-container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card profile-card">
          <div class="card-body">
            <h2>Manage Company Profile</h2>
            <?php 
              if (isset($success)) {
                  echo '<div class="alert alert-success">'.$success.'</div>';
              }
              if (isset($error)) {
                  echo '<div class="alert alert-danger">'.$error.'</div>';
              }
            ?>
            <form action="profile.php" method="POST">
              <!-- Company Name -->
              <div class="form-group">
                <label for="name">Company Name</label>
                <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
              </div>
              <!-- Company Description -->
              <div class="form-group">
                <label for="description">Company Description</label>
                <textarea name="description" id="description" rows="4" class="form-control" placeholder="Describe your company"><?php echo isset($user['description']) ? htmlspecialchars($user['description']) : ''; ?></textarea>
              </div>
              <!-- Company Address -->
              <div class="form-group">
                <label for="address">Company Address</label>
                <textarea name="address" id="address" rows="2" class="form-control" placeholder="Enter your address" required><?php echo htmlspecialchars($user['address']); ?></textarea>
              </div>
              <!-- Contact Phone -->
              <div class="form-group">
                <label for="phone">Contact Phone</label>
                <input type="tel" name="phone" id="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
              </div>
              <!-- Company Website -->
              <div class="form-group">
                <label for="website">Company Website</label>
                <input type="url" name="website" id="website" class="form-control" placeholder="https://example.com" value="<?php echo isset($user['website']) ? htmlspecialchars($user['website']) : ''; ?>">
              </div>
              <button type="submit" class="btn btn-custom btn-block">Update Profile</button>
            </form>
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
