<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'company') {
    header("Location: " . BASE_URL . "company/login.php");
    exit();
}
require_once __DIR__ . '/../config.php';

$user_id = $_SESSION['user_id'];
// Fetch company details
$query = "SELECT * FROM users WHERE id='$user_id'";
$result = $conn->query($query);
$user = $result->fetch_assoc();

// Fetch internships count for this company
$internshipCountQuery = "SELECT COUNT(*) AS count FROM internships WHERE company_id='$user_id'";
$internshipResult = $conn->query($internshipCountQuery);
$internshipCount = $internshipResult->fetch_assoc()['count'];

// Fetch total applications on company's internships
$applicationCountQuery = "SELECT COUNT(*) AS count FROM applications a JOIN internships i ON a.internship_id=i.id WHERE i.company_id='$user_id'";
$applicationResult = $conn->query($applicationCountQuery);
$applicationCount = $applicationResult->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Company Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS, Font Awesome and custom styles -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <style>
    body {
      background-color: #f0f2f5;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    /* Sidebar styling */
    .sidebar {
      background: linear-gradient(135deg, #00aaff, #007acc);
      min-height: 100vh;
      padding: 30px 20px;
      color: #fff;
    }
    .sidebar h4 {
      font-weight: bold;
      margin-bottom: 30px;
    }
    .sidebar a {
      display: block;
      color: #fff;
      text-decoration: none;
      padding: 12px 15px;
      margin-bottom: 15px;
      border-radius: 4px;
      transition: background-color 0.3s;
    }
    .sidebar a:hover, .sidebar a.active {
      background: rgba(255, 255, 255, 0.2);
    }
    /* Main content styling */
    .main-content {
      padding: 30px;
    }
    .dashboard-header {
      margin-bottom: 30px;
    }
    .dashboard-header h2 {
      font-weight: bold;
    }
    .dashboard-header p {
      font-size: 1.1rem;
      color: #555;
    }
    /* Dashboard Cards */
    .dashboard-card {
      background: #fff;
      border: none;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      padding: 20px;
      margin-bottom: 20px;
      text-align: center;
    }
    .dashboard-card .card-icon {
      font-size: 3rem;
      color: #007acc;
      margin-bottom: 10px;
    }
    .dashboard-card .card-title {
      font-size: 1.2rem;
      margin-bottom: 5px;
      font-weight: bold;
    }
    .dashboard-card .card-value {
      font-size: 1.8rem;
      font-weight: bold;
      color: #333;
    }
    @media (max-width: 767px) {
      .sidebar {
        min-height: auto;
        text-align: center;
      }
    }
  </style>
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-3 sidebar">
        <h4><i class="fas fa-building"></i> Company Dashboard</h4>
        <a href="<?php echo BASE_URL; ?>company/profile.php"><i class="fas fa-user-cog"></i> Manage Profile</a>
        <a href="<?php echo BASE_URL; ?>company/manage_applications.php"><i class="fas fa-tasks"></i> Manage Applications</a>
        <a href="<?php echo BASE_URL; ?>company/post_internship.php"><i class="fas fa-plus-circle"></i> Post Internship</a>
        <a href="<?php echo BASE_URL; ?>company/notifications.php"><i class="fas fa-bell"></i> Notifications</a>
        <a href="<?php echo BASE_URL; ?>report.php"><i class="fas fa-exclamation-triangle"></i> Report Student</a>

      </div>
      <!-- Main Content Area -->
      <div class="col-md-9 main-content">
        <div class="dashboard-header">
          <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
          <p>Manage your company details and track your internship postings and applications using the sidebar options.</p>
        </div>
        <!-- Dashboard Summary Cards -->
        <div class="row">
          <div class="col-md-4">
            <div class="dashboard-card">
              <div class="card-icon"><i class="fas fa-briefcase"></i></div>
              <div class="card-title">Internships Posted</div>
              <div class="card-value"><?php echo $internshipCount; ?></div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="dashboard-card">
              <div class="card-icon"><i class="fas fa-file-alt"></i></div>
              <div class="card-title">Total Applications</div>
              <div class="card-value"><?php echo $applicationCount; ?></div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="dashboard-card">
              <div class="card-icon"><i class="fas fa-bell"></i></div>
              <div class="card-title">Notifications</div>
              <div class="card-value">New</div>
              <!-- Replace "New" with a query result of unread notifications if desired -->
            </div>
          </div>
        </div>
        <!-- Additional dashboard widgets can be added here -->
      </div>
    </div>
  </div>
  <?php include(__DIR__ . '/../includes/footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
