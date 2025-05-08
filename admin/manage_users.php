<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: " . BASE_URL . "admin/login.php");
    exit();
}
require_once __DIR__ . '/../config.php';

// Process activation toggle if 'toggle' parameter is provided
if (isset($_GET['toggle'])) {
    $toggleId = intval($_GET['toggle']);
    // Optionally, prevent deactivating the main admin account
    $userQuery = "SELECT role, is_active FROM users WHERE id = $toggleId";
    $userResult = $conn->query($userQuery);
    if ($userResult && $userRow = $userResult->fetch_assoc()) {
        // For example, you might want to prevent deactivating admins:
        if ($userRow['role'] == 'admin') {
            // Do not toggle admin account
        } else {
            $newStatus = $userRow['is_active'] ? 0 : 1;
            $updateQuery = "UPDATE users SET is_active = $newStatus WHERE id = $toggleId";
            $conn->query($updateQuery);
        }
    }
}

// Process deletion if 'delete' parameter is provided (optional)
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    // Prevent deletion of admin users, if desired.
    $deleteQuery = "DELETE FROM users WHERE id = '$deleteId' AND role != 'admin'";
    $conn->query($deleteQuery);
}

// Fetch all users
$query  = "SELECT * FROM users";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    .table th, .table td {
        vertical-align: middle;
    }
    .action-btn {
        margin-right: 5px;
    }
  </style>
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container mt-5">
    <h2>All Registered Users</h2>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name / Company Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($user = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $user['id']; ?></td>
            <td><?php echo htmlspecialchars($user['name']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><?php echo htmlspecialchars($user['role']); ?></td>
            <td>
              <?php echo $user['is_active'] ? '<span class="text-success">Active</span>' : '<span class="text-danger">Deactivated</span>'; ?>
            </td>
            <td>
              <?php if ($user['role'] != 'admin'): ?>
                <!-- Toggle Activation -->
                <a href="<?php echo BASE_URL; ?>admin/manage_users.php?toggle=<?php echo $user['id']; ?>" class="btn btn-sm btn-info action-btn">
                  <?php echo $user['is_active'] ? 'Deactivate' : 'Activate'; ?>
                </a>
                <!-- Remove User -->
                <button onclick="confirmDeletion(<?php echo $user['id']; ?>)" class="btn btn-sm btn-danger">Remove</button>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <?php include(__DIR__ . '/../includes/footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script>
    function confirmDeletion(userId) {
      if (confirm("Are you sure you want to remove this user?")) {
        window.location.href = "<?php echo BASE_URL; ?>admin/manage_users.php?delete=" + userId;
      }
    }
  </script>
</body>
</html>
