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

// (Optional) Calculate any dashboard metrics for students
// For example: number of applications, profile completeness, etc.
$appliedQuery = "SELECT COUNT(*) AS count FROM applications WHERE student_id='$user_id'";
$appliedResult = $conn->query($appliedQuery);
$appliedCount = $appliedResult->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS and Font Awesome -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        /* Sidebar styling */
        .sidebar {
            background: linear-gradient(135deg, #007bff, #0056b3);
            min-height: 100vh;
            padding: 30px 20px;
            color: #fff;
        }
        .sidebar h4 {
            margin-bottom: 30px;
            font-weight: bold;
        }
        .sidebar a {
            display: block;
            padding: 12px 15px;
            margin-bottom: 15px;
            color: #fff;
            text-decoration: none;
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
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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
                <h4><i class="fas fa-user-graduate"></i> Student Dashboard</h4>
                <a href="<?php echo BASE_URL; ?>student/profile.php"><i class="fas fa-user-cog"></i> Manage Profile</a>
                <a href="<?php echo BASE_URL; ?>student/apply.php"><i class="fas fa-paper-plane"></i> Apply for Internship</a>
                <a href="<?php echo BASE_URL; ?>student/history.php"><i class="fas fa-history"></i> Application History</a>
                <a href="<?php echo BASE_URL; ?>student/notifications.php"><i class="fas fa-bell"></i> Notifications</a>
                <a href="<?php echo BASE_URL; ?>report.php"><i class="fas fa-exclamation-triangle"></i> Report Company</a>

            </div>
            <!-- Main Content -->
            <div class="col-md-9 main-content">
                <div class="dashboard-header">
                    <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
                    <p>Use the sidebar to manage your profile, apply for internships, view your application history, and check notifications.</p>
                </div>
                <!-- Example Dashboard Card -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="dashboard-card">
                            <div class="card-icon"><i class="fas fa-file-alt"></i></div>
                            <div class="card-title">Applications Sent</div>
                            <div class="card-value"><?php echo $appliedCount; ?></div>
                        </div>
                    </div>
                    <!-- Additional cards can be added here -->
                </div>
            </div>
        </div>
    </div>
    <?php include(__DIR__ . '/../includes/footer.php'); ?>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
