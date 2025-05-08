<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
  header("Location: " . BASE_URL . "admin/login.php");
  exit();
}
require_once __DIR__ . '/../config.php';

$sender_id = $_SESSION['user_id'];
$errors = array();
$success = "";

// Process the notification form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_notification'])) {
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    
    // Get selected student and company IDs (if any)
    $selected_students = isset($_POST['students']) ? $_POST['students'] : array();
    $selected_companies = isset($_POST['companies']) ? $_POST['companies'] : array();

    if (empty($message)) {
        $errors[] = "Message cannot be empty.";
    }
    if (empty($selected_students) && empty($selected_companies)) {
        $errors[] = "Please select at least one student or company.";
    }
    
    if (empty($errors)) {
        // Send notifications to selected students
        foreach ($selected_students as $student_id) {
            $student_id = intval($student_id);
            $query = "INSERT INTO notifications (sender_id, receiver_role, receiver_id, message) 
                      VALUES ($sender_id, 'student', $student_id, '$message')";
            $conn->query($query);
        }
        // Send notifications to selected companies
        foreach ($selected_companies as $company_id) {
            $company_id = intval($company_id);
            $query = "INSERT INTO notifications (sender_id, receiver_role, receiver_id, message) 
                      VALUES ($sender_id, 'company', $company_id, '$message')";
            $conn->query($query);
        }
        $success = "Notifications sent successfully.";
    }
}

// Fetch list of all students
$studentQuery = "SELECT id, name, email FROM users WHERE role = 'student' ORDER BY name ASC";
$studentResult = $conn->query($studentQuery);

// Fetch list of all companies
$companyQuery = "SELECT id, name, email FROM users WHERE role = 'company' ORDER BY name ASC";
$companyResult = $conn->query($companyQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Notifications</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS and Font Awesome -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <style>
      .notify-container {
          margin-top: 50px;
          margin-bottom: 50px;
      }
      .notify-card {
          padding: 20px;
          margin-bottom: 15px;
          border: 1px solid #ddd;
          border-radius: 5px;
          background: #fff;
      }
      .notify-card p {
          margin: 0;
      }
      .notify-card small {
          color: #777;
      }
      .list-container {
          margin-bottom: 20px;
      }
      .list-container h5 {
          margin-bottom: 10px;
      }
      .user-list {
          max-height: 300px;
          overflow-y: auto;
          border: 1px solid #ddd;
          border-radius: 5px;
          padding: 10px;
          background: #f9f9f9;
      }
      .user-item {
          padding: 5px 0;
          border-bottom: 1px solid #eee;
      }
      .user-item:last-child {
          border-bottom: none;
      }
  </style>
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container notify-container">
    <h2 class="mb-4">Admin Notifications</h2>
    
    <!-- Send Notification Form -->
    <div class="card p-4 mb-4">
      <?php 
      if (!empty($errors)) {
          echo '<div class="alert alert-danger">'.implode("<br>", $errors).'</div>';
      }
      if (!empty($success)) {
          echo '<div class="alert alert-success">'.$success.'</div>';
      }
      ?>
      <form action="notify.php" method="POST">
        <div class="form-group">
          <label for="message">Notification Message</label>
          <textarea name="message" id="message" class="form-control" rows="4" placeholder="Enter your notification message" required></textarea>
        </div>
        <!-- List of Students -->
        <div class="list-container">
          <h5>Students</h5>
          <div class="user-list">
            <?php if ($studentResult->num_rows > 0): ?>
              <?php while ($student = $studentResult->fetch_assoc()): ?>
                <div class="user-item">
                  <input type="checkbox" name="students[]" value="<?php echo $student['id']; ?>"> 
                  <?php echo htmlspecialchars($student['name']) . " (" . htmlspecialchars($student['email']) . ")"; ?>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <p>No students found.</p>
            <?php endif; ?>
          </div>
        </div>
        <!-- List of Companies -->
        <div class="list-container">
          <h5>Companies</h5>
          <div class="user-list">
            <?php if ($companyResult->num_rows > 0): ?>
              <?php while ($company = $companyResult->fetch_assoc()): ?>
                <div class="user-item">
                  <input type="checkbox" name="companies[]" value="<?php echo $company['id']; ?>"> 
                  <?php echo htmlspecialchars($company['name']) . " (" . htmlspecialchars($company['email']) . ")"; ?>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <p>No companies found.</p>
            <?php endif; ?>
          </div>
        </div>
        <button type="submit" name="send_notification" class="btn btn-primary btn-block">Send Notification</button>
      </form>
    </div>
    
    <!-- Received Notifications Section for Admin -->
    <h4>Received Notifications</h4>
    <?php
    // Fetch notifications intended for admin (you may want to filter by admin or all if desired)
    $adminNotifQuery = "SELECT * FROM notifications WHERE receiver_role = 'admin' ORDER BY created_at DESC";
    $adminNotifResult = $conn->query($adminNotifQuery);
    ?>
    <?php if ($adminNotifResult->num_rows > 0): ?>
      <?php while ($notif = $adminNotifResult->fetch_assoc()): ?>
        <div class="notify-card">
          <p><?php echo htmlspecialchars($notif['message']); ?></p>
          <small>Received on: <?php echo $notif['created_at']; ?></small>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No notifications available.</p>
    <?php endif; ?>
  </div>
  <?php include(__DIR__ . '/../includes/footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
