<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'company') {
    header("Location: " . BASE_URL . "company/login.php");
    exit();
}
require_once __DIR__ . '/../config.php';

$user_id = $_SESSION['user_id'];

// Process targeted notification sending
$sendErrors = array();
$sendSuccess = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['targeted_notification'])) {
    // Check if any student is selected
    if (isset($_POST['selected_students']) && !empty($_POST['selected_students'])) {
        $message = mysqli_real_escape_string($conn, trim($_POST['message']));
        if (empty($message)) {
            $sendErrors[] = "Message cannot be empty.";
        } else {
            $selectedStudents = $_POST['selected_students'];
            foreach ($selectedStudents as $student_id) {
                $student_id = intval($student_id);
                $query = "INSERT INTO notifications (sender_id, receiver_role, receiver_id, message)
                          VALUES ($user_id, 'student', $student_id, '$message')";
                $conn->query($query);
            }
            $sendSuccess = "Notification sent to selected students successfully.";
        }
    } else {
        $sendErrors[] = "Please select at least one student.";
    }
}

// Fetch list of students who have applied to this company's internships
$studentsQuery = "SELECT DISTINCT u.id, u.name, u.email 
                  FROM applications a 
                  JOIN users u ON a.student_id = u.id 
                  JOIN internships i ON a.internship_id = i.id 
                  WHERE i.company_id = '$user_id'";
$studentsResult = $conn->query($studentsQuery);

// Fetch notifications intended for companies (broadcast or targeted with receiver_id IS NULL)
$notifQuery = "SELECT * FROM notifications WHERE receiver_role = 'company' ORDER BY created_at DESC";
$notifResult = $conn->query($notifQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Company Notifications</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    .notify-container {
      margin-top: 50px;
      margin-bottom: 50px;
    }
    .send-notif-form {
      padding: 20px;
      background: #f8f9fa;
      border: 1px solid #ddd;
      border-radius: 5px;
      margin-bottom: 40px;
    }
    .send-notif-form h4 {
      margin-bottom: 20px;
    }
    .student-list {
      max-height: 300px;
      overflow-y: auto;
      margin-bottom: 15px;
      border: 1px solid #ddd;
      border-radius: 5px;
      padding: 10px;
      background: #fff;
    }
    .student-item {
      padding: 5px;
      border-bottom: 1px solid #eee;
    }
    .student-item:last-child {
      border-bottom: none;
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
  </style>
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container notify-container">
    <h2 class="mb-4">Company Notifications</h2>
    
    <!-- Send Targeted Notification Section -->
    <div class="send-notif-form">
      <h4>Send Notification to Selected Students</h4>
      <?php 
      if (!empty($sendErrors)) {
          echo '<div class="alert alert-danger">' . implode("<br>", $sendErrors) . '</div>';
      }
      if (!empty($sendSuccess)) {
          echo '<div class="alert alert-success">' . $sendSuccess . '</div>';
      }
      ?>
      <form action="notifications.php" method="POST">
        <div class="form-group">
          <label for="message">Notification Message</label>
          <textarea name="message" id="message" class="form-control" rows="4" placeholder="Enter your notification message" required></textarea>
        </div>
        <div class="form-group">
          <label>Select Students to Notify</label>
          <div class="student-list">
            <?php
            if ($studentsResult->num_rows > 0) {
                while ($student = $studentsResult->fetch_assoc()) {
                    ?>
                    <div class="student-item">
                        <input type="checkbox" name="selected_students[]" value="<?php echo $student['id']; ?>"> 
                        <?php echo htmlspecialchars($student['name']) . " (" . htmlspecialchars($student['email']) . ")"; ?>
                    </div>
                    <?php
                }
            } else {
                echo "No students have applied to your internships yet.";
            }
            ?>
          </div>
        </div>
        <button type="submit" name="targeted_notification" class="btn btn-primary">Send Notification</button>
      </form>
    </div>
    
    <!-- Received Notifications Section -->
    <h4>Received Notifications</h4>
    <?php if ($notifResult->num_rows > 0): ?>
      <?php while ($notif = $notifResult->fetch_assoc()): ?>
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
