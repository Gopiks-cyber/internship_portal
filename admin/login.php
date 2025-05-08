<?php
session_start();
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and retrieve input
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password_input = $_POST['password'];

    // Query the admin user
    $query = "SELECT * FROM users WHERE email='$email' AND role='admin'";
    $result = $conn->query($query);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        // Verify the password
        if (password_verify($password_input, $user['password'])) {
            // Check if account is active
            if ($user['is_active'] == 1) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                header("Location: " . BASE_URL . "admin/dashboard.php");
                exit();
            } else {
                $error = "Your account has been deactivated. Please contact the administrator.";
            }
        } else {
            $error = "Invalid Credentials.";
        }
    } else {
        $error = "Admin not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <?php include(__DIR__ . '/../includes/header.php'); ?>
    <div class="container mt-5">
        <h2 class="text-center">Admin Login</h2>
        <?php if(isset($error)) { echo '<div class="alert alert-danger">'.$error.'</div>'; } ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
    </div>
    <?php include(__DIR__ . '/../includes/footer.php'); ?>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
