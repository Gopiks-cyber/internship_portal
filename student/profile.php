<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: " . BASE_URL . "student/login.php");
    exit();
}
require_once __DIR__ . '/../config.php';

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id='$user_id'";
$result = $conn->query($query);
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $dob      = mysqli_real_escape_string($conn, $_POST['dob']);
    $gender   = mysqli_real_escape_string($conn, $_POST['gender']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);
    $interest = mysqli_real_escape_string($conn, $_POST['interest']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);

    $updateQuery = "UPDATE users SET 
                      name='$name',
                      dob='$dob',
                      gender='$gender',
                      address='$address',
                      area_of_interest='$interest',
                      phone='$phone'
                    WHERE id='$user_id'";
    if ($conn->query($updateQuery)) {
        $success = "Profile updated successfully.";
        // Refresh the data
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
  <title>Manage Profile - Student Dashboard</title>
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
            <h2>Manage Profile</h2>
            <?php if(isset($success)) { echo '<div class="alert alert-success">'.$success.'</div>'; } ?>
            <?php if(isset($error)) { echo '<div class="alert alert-danger">'.$error.'</div>'; } ?>
            <form action="profile.php" method="POST">
              <!-- Full Name -->
              <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
              </div>
              <!-- Date of Birth -->
              <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" name="dob" id="dob" class="form-control" value="<?php echo htmlspecialchars($user['dob']); ?>" required>
              </div>
              <!-- Gender Field -->
              <div class="form-group">
                <label for="gender">Gender</label>
                <select name="gender" id="gender" class="form-control" required>
                  <option value="">Select Gender</option>
                  <option value="male" <?php if($user['gender']=='male') echo 'selected'; ?>>Male</option>
                  <option value="female" <?php if($user['gender']=='female') echo 'selected'; ?>>Female</option>
                  <option value="other" <?php if($user['gender']=='other') echo 'selected'; ?>>Other</option>
                </select>
              </div>
              <!-- Residential Address -->
              <div class="form-group">
                <label for="address">Residential Address</label>
                <textarea name="address" id="address" rows="2" class="form-control" required><?php echo htmlspecialchars($user['address']); ?></textarea>
              </div>
              <!-- Area of Interest -->
              <div class="form-group">
                <label for="interest">Area of Interest</label>
                <input type="text" name="interest" id="interest" class="form-control" value="<?php echo htmlspecialchars($user['area_of_interest']); ?>" required>
              </div>
              <!-- Phone Number -->
              <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" name="phone" id="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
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
