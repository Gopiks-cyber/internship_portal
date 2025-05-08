<?php
// student/history.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
  header("Location: " . BASE_URL . "student/login.php");
  exit();
}
require_once __DIR__ . '/../config.php';
$user_id = $_SESSION['user_id'];
$query = "SELECT a.*, i.title FROM applications a JOIN internships i ON a.internship_id = i.id WHERE a.student_id='$user_id'";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Application History</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container mt-5">
    <h2>Your Application History</h2>
    <table class="table table-bordered">
      <thead>
         <tr>
           <th>Internship Title</th>
           <th>Status</th>
           <th>Applied At</th>
         </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
         <tr>
           <td><?php echo htmlspecialchars($row['title']); ?></td>
           <td><?php echo htmlspecialchars($row['status']); ?></td>
           <td><?php echo htmlspecialchars($row['applied_at']); ?></td>
         </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <?php include(__DIR__ . '/../includes/footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
