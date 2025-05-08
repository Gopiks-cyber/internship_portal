<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: " . BASE_URL . "student/login.php");
    exit();
}
require_once __DIR__ . '/../config.php';

$user_id = $_SESSION['user_id'];

// Fetch notifications intended for students
$notificationQuery = "SELECT * FROM notifications WHERE receiver_role = 'student' ORDER BY created_at DESC";
$notificationResult = $conn->query($notificationQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Notifications</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    .notification-container {
      margin-top: 50px;
      margin-bottom: 50px;
    }
    .notification-card {
      padding: 20px;
      margin-bottom: 10px;
      border: 1px solid #ddd;
      border-radius: 5px;
      background: #fff;
    }
    .notification-time {
      font-size: 0.9rem;
      color: #777;
    }
  </style>
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container notification-container">
    <h2 class="mb-4">Your Notifications</h2>
    <?php if ($notificationResult->num_rows > 0): ?>
      <?php while ($row = $notificationResult->fetch_assoc()): ?>
        <div class="notification-card">
          <p><?php echo htmlspecialchars($row['message']); ?></p>
          <p class="notification-time">Received on: <?php echo $row['created_at']; ?></p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No notifications available.</p>
    <?php endif; ?>
  </div>
  <?php include(__DIR__ . '/../includes/footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
