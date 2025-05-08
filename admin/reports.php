<?php
// admin/reports.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
  header("Location: " . BASE_URL . "admin/login.php");
  exit();
}
require_once __DIR__ . '/../config.php';

// Query data for reports:
$studentsQuery = "SELECT COUNT(*) AS count FROM users WHERE role='student'";
$companiesQuery = "SELECT COUNT(*) AS count FROM users WHERE role='company'";
$internshipsQuery = "SELECT COUNT(*) AS count FROM internships";
$applicationsQuery = "SELECT COUNT(*) AS count FROM applications";
$pendingApplicationsQuery = "SELECT COUNT(*) AS count FROM applications WHERE status='pending'";
$acceptedApplicationsQuery = "SELECT COUNT(*) AS count FROM applications WHERE status='accept'";
$rejectedApplicationsQuery = "SELECT COUNT(*) AS count FROM applications WHERE status='reject'";

$studentsResult = $conn->query($studentsQuery);
$companiesResult = $conn->query($companiesQuery);
$internshipsResult = $conn->query($internshipsQuery);
$applicationsResult = $conn->query($applicationsQuery);
$pendingResult = $conn->query($pendingApplicationsQuery);
$acceptedResult = $conn->query($acceptedApplicationsQuery);
$rejectedResult = $conn->query($rejectedApplicationsQuery);

$studentsCount = $studentsResult->fetch_assoc()['count'];
$companiesCount = $companiesResult->fetch_assoc()['count'];
$internshipsCount = $internshipsResult->fetch_assoc()['count'];
$applicationsCount = $applicationsResult->fetch_assoc()['count'];
$pendingCount = $pendingResult->fetch_assoc()['count'];
$acceptedCount = $acceptedResult->fetch_assoc()['count'];
$rejectedCount = $rejectedResult->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Reports & Analytics</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <!-- Include Chart.js from CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container mt-5">
    <h2>Admin Reports & Analytics</h2>
    
    <!-- Quick statistics cards -->
    <div class="row mt-4">
      <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
          <div class="card-body">
            <h5 class="card-title">Students</h5>
            <p class="card-text"><?php echo $studentsCount; ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
          <div class="card-body">
            <h5 class="card-title">Companies</h5>
            <p class="card-text"><?php echo $companiesCount; ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
          <div class="card-body">
            <h5 class="card-title">Internships</h5>
            <p class="card-text"><?php echo $internshipsCount; ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
          <div class="card-body">
            <h5 class="card-title">Applications</h5>
            <p class="card-text"><?php echo $applicationsCount; ?></p>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Chart: Application Status Distribution -->
    <div class="row mt-5">
      <div class="col-md-12">
        <canvas id="applicationsChart" width="400" height="150"></canvas>
      </div>
    </div>
    
    <script>
      var ctx = document.getElementById('applicationsChart').getContext('2d');
      var applicationsChart = new Chart(ctx, {
          type: 'pie',
          data: {
              labels: ['Pending', 'Accepted', 'Rejected'],
              datasets: [{
                  data: [<?php echo $pendingCount; ?>, <?php echo $acceptedCount; ?>, <?php echo $rejectedCount; ?>],
                  backgroundColor: ['#ffc107', '#28a745', '#dc3545']
              }]
          },
          options: {
              title: {
                  display: true,
                  text: 'Applications Status Distribution'
              }
          }
      });
    </script>
  </div>
  
  <?php include(__DIR__ . '/../includes/footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
