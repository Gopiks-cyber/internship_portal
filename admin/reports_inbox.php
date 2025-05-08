<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: " . BASE_URL . "admin/login.php");
    exit();
}
require_once __DIR__ . '/../config.php';

// Query to fetch all reports, including reporter and reported user details
$reportsQuery = "SELECT r.*, 
                    ru.name AS reporter_name, ru.email AS reporter_email, ru.role AS reporter_role,
                    ru2.name AS reported_name, ru2.email AS reported_email, ru2.role AS reported_role
                 FROM reports r
                 JOIN users ru ON r.reporter_id = ru.id
                 JOIN users ru2 ON r.reported_id = ru2.id
                 ORDER BY r.created_at DESC";
$reportsResult = $conn->query($reportsQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Inbox - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .report-container {
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .report-table th, .report-table td {
            vertical-align: middle !important;
        }
        .report-table small {
            display: block;
            color: #777;
        }
    </style>
</head>
<body>
    <?php include(__DIR__ . '/../includes/header.php'); ?>
    <div class="container report-container">
        <h2 class="mb-4">Report Inbox</h2>
        <?php if ($reportsResult->num_rows > 0): ?>
        <table class="table table-bordered report-table">
            <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>Reporter</th>
                    <th>Reported</th>
                    <th>Reason</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Reported On</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($report = $reportsResult->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $report['id']; ?></td>
                    <td>
                        <?php echo htmlspecialchars($report['reporter_name']); ?>
                        <small><?php echo htmlspecialchars($report['reporter_email']); ?></small>
                        <small><?php echo ucfirst($report['reporter_role']); ?></small>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($report['reported_name']); ?>
                        <small><?php echo htmlspecialchars($report['reported_email']); ?></small>
                        <small><?php echo ucfirst($report['reported_role']); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($report['reason']); ?></td>
                    <td><?php echo htmlspecialchars($report['description']); ?></td>
                    <td><?php echo ucfirst($report['status']); ?></td>
                    <td><?php echo $report['created_at']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p>No reports found.</p>
        <?php endif; ?>
    </div>
    <?php include(__DIR__ . '/../includes/footer.php'); ?>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
