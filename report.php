<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is either a student or a company
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['student', 'company'])) {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

$reporter_id = $_SESSION['user_id'];
$reporter_role = $_SESSION['role'];

// Determine what the reporter can report
if ($reporter_role == 'student') {
    // A student can report a company
    $reported_role = 'company';
    $query = "SELECT id, name, email FROM users WHERE role = 'company' ORDER BY name ASC";
} elseif ($reporter_role == 'company') {
    // A company can report a student
    $reported_role = 'student';
    $query = "SELECT id, name, email FROM users WHERE role = 'student' ORDER BY name ASC";
}

$reportedResult = $conn->query($query);

$error = "";
$success = "";

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reported_id = intval($_POST['reported_id']);
    $reason = mysqli_real_escape_string($conn, trim($_POST['reason']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    
    if (empty($reason)) {
        $error = "Reason is required.";
    } else {
        $insertQuery = "INSERT INTO reports (reporter_id, reported_id, reported_role, reason, description, status)
                        VALUES ($reporter_id, $reported_id, '$reported_role', '$reason', '$description', 'pending')";
        if ($conn->query($insertQuery)) {
            $success = "Report submitted successfully.";
        } else {
            $error = "Failed to submit report. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report <?php echo ucfirst($reported_role); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .report-container {
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .report-card {
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .report-card h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: 600;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container report-container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="report-card">
                    <h2>Report <?php echo ucfirst($reported_role); ?></h2>
                    <?php 
                    if (!empty($error)) {
                        echo '<div class="alert alert-danger">' . $error . '</div>';
                    }
                    if (!empty($success)) {
                        echo '<div class="alert alert-success">' . $success . '</div>';
                    }
                    ?>
                    <form action="report.php" method="POST">
                        <div class="form-group">
                            <label for="reported_id">Select <?php echo ucfirst($reported_role); ?></label>
                            <select name="reported_id" id="reported_id" class="form-control" required>
                                <option value="">--Select--</option>
                                <?php while ($row = $reportedResult->fetch_assoc()): ?>
                                    <option value="<?php echo $row['id']; ?>">
                                        <?php echo htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['email']) . ")"; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="reason">Reason</label>
                            <input type="text" name="reason" id="reason" class="form-control" placeholder="Enter reason for reporting" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description (Optional)</label>
                            <textarea name="description" id="description" rows="4" class="form-control" placeholder="Provide additional details"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Submit Report</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
