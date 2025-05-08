<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'company') {
    header("Location: " . BASE_URL . "company/login.php");
    exit();
}
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    $sender_id = $_SESSION['user_id'];
    $errors = array();
    
    if (empty($message)) {
        $errors[] = "Message cannot be empty.";
    }
    
    if (empty($errors)) {
        // Company can only notify students
        $query = "INSERT INTO notifications (sender_id, receiver_role, message) VALUES ($sender_id, 'student', '$message')";
        if($conn->query($query)) {
            $success = "Notification sent to students successfully.";
        } else {
            $errors[] = "Failed to send notification.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Company Notification</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
      .notify-container {
          margin-top: 50px;
          margin-bottom: 50px;
      }
      .notify-card {
          padding: 30px;
          box-shadow: 0 4px 12px rgba(0,0,0,0.1);
          border: none;
          border-radius: 10px;
      }
      .notify-card h2 {
          text-align: center;
          margin-bottom: 20px;
          font-weight: bold;
      }
  </style>
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container notify-container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card notify-card">
          <div class="card-body">
            <h2>Notify Students</h2>
            <?php
            if (isset($errors) && count($errors) > 0) {
                echo '<div class="alert alert-danger">'.implode('<br>', $errors).'</div>';
            }
            if (isset($success)) {
                echo '<div class="alert alert-success">'.$success.'</div>';
            }
            ?>
            <form action="notify.php" method="POST">
              <div class="form-group">
                <label for="message">Notification Message</label>
                <textarea name="message" id="message" class="form-control" rows="5" placeholder="Enter your notification message" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary btn-block">Send Notification</button>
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
