<?php
// superuser/dashboard.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin' || empty($_SESSION['is_superuser'])) {
    header("Location: " . BASE_URL . "admin/login.php");
    exit();
}
require_once __DIR__ . '/../config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Superuser Dashboard</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <?php include(__DIR__ . '/../includes/header.php'); ?>
    <div class="container mt-5">
        <h2>Superuser Dashboard</h2>
        <p>This dashboard includes advanced system controls and global settings available only to the superuser.</p>
        <!-- Add additional superuser functionality here -->
        <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="btn btn-secondary">Back to Admin Dashboard</a>
    </div>
    <?php include(__DIR__ . '/../includes/footer.php'); ?>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
