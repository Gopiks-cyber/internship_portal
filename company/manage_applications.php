<?php
// company/manage_applications.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'company') {
  header("Location: " . BASE_URL . "company/login.php");
  exit();
}
require_once __DIR__ . '/../config.php';
$company_id = $_SESSION['user_id'];

// Process application status updates (accept/reject)
if (isset($_GET['application_id']) && isset($_GET['action'])) {
  $application_id = intval($_GET['application_id']);
  $action         = $_GET['action']; // should be 'accept' or 'reject'
  if ($action == 'accept' || $action == 'reject') {
    $updateQuery = "UPDATE applications SET status='$action' WHERE id='$application_id'";
    $conn->query($updateQuery);
  }
}

// Process removal of an internship posted by the company
if (isset($_GET['remove_internship'])) {
  $internship_id = intval($_GET['remove_internship']);
  // Verify that the internship belongs to this company
  $checkQuery = "SELECT * FROM internships WHERE id='$internship_id' AND company_id='$company_id'";
  $checkResult = $conn->query($checkQuery);
  if ($checkResult->num_rows == 1) {
      $deleteQuery = "DELETE FROM internships WHERE id='$internship_id' AND company_id='$company_id'";
      if ($conn->query($deleteQuery)) {
          $msg = "Internship removed successfully.";
      } else {
          $msg = "Error removing internship.";
      }
  } else {
      $msg = "Unauthorized operation.";
  }
}

// Fetch applications for internships posted by this company
$applicationsQuery = "SELECT a.*, i.title, u.name as student_name, u.email as student_email 
                      FROM applications a
                      JOIN internships i ON a.internship_id = i.id
                      JOIN users u ON a.student_id = u.id
                      WHERE i.company_id = '$company_id'";
$applicationsResult = $conn->query($applicationsQuery);

// Fetch internships posted by the company
$internshipsQuery = "SELECT * FROM internships WHERE company_id='$company_id'";
$internshipsResult = $conn->query($internshipsQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Applications & Internships</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script>
    function confirmDeletion(id, type) {
      let message = "";
      if (type === 'internship') {
         message = "Are you sure you want to remove this internship?";
      }
      if (confirm(message)) {
         if (type === 'internship') {
             window.location.href = "<?php echo BASE_URL; ?>company/manage_applications.php?remove_internship=" + id;
         }
      }
    }
  </script>
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container mt-5">
    <?php if(isset($msg)) { echo '<div class="alert alert-info">' . $msg . '</div>'; } ?>
    
    <h2>Manage Applications</h2>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Internship Title</th>
          <th>Student Name</th>
          <th>Student Email</th>
          <th>CV</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $applicationsResult->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
            <td><?php echo htmlspecialchars($row['student_email']); ?></td>
            <td>
              <a href="<?php echo BASE_URL; ?>uploads/cvs/<?php echo htmlspecialchars($row['cv']); ?>" download>Download CV</a>
            </td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <td>
              <?php if ($row['status'] == 'pending'): ?>
                <a href="<?php echo BASE_URL; ?>company/manage_applications.php?application_id=<?php echo $row['id']; ?>&action=accept" class="btn btn-success btn-sm">Accept</a>
                <a href="<?php echo BASE_URL; ?>company/manage_applications.php?application_id=<?php echo $row['id']; ?>&action=reject" class="btn btn-danger btn-sm">Reject</a>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    
    <hr>
    
    <h2>Your Posted Internships</h2>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Internship Title</th>
          <th>Description</th>
          <th>Location</th>
          <th>Duration</th>
          <th>Posted On</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($internship = $internshipsResult->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($internship['title']); ?></td>
            <td><?php echo htmlspecialchars($internship['description']); ?></td>
            <td><?php echo htmlspecialchars($internship['location']); ?></td>
            <td><?php echo htmlspecialchars($internship['duration']); ?></td>
            <td><?php echo htmlspecialchars($internship['created_at']); ?></td>
            <td>
              <button onclick="confirmDeletion(<?php echo $internship['id']; ?>, 'internship')" class="btn btn-danger btn-sm">Remove</button>
            </td>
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
