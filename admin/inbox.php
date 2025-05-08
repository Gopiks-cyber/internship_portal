<?php
// admin/inbox.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: " . BASE_URL . "admin/login.php");
    exit();
}
require_once __DIR__ . '/../config.php';

// Process deletion if a message ID is passed via GET (optional)
if (isset($_GET['delete'])) {
    $msgId = intval($_GET['delete']);
    $deleteQuery = "DELETE FROM contact_messages WHERE id = $msgId";
    $conn->query($deleteQuery);
}

// Fetch all contact messages
$query = "SELECT * FROM contact_messages ORDER BY created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Inbox</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Include Bootstrap CSS -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script>
    function confirmDeletion(id) {
      if (confirm("Are you sure you want to delete this message?")) {
        window.location.href = "<?php echo BASE_URL; ?>admin/inbox.php?delete=" + id;
      }
    }
  </script>
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container mt-5">
    <h2>Admin Inbox</h2>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Subject</th>
          <th>Message</th>
          <th>Received At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($msg = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $msg['id']; ?></td>
            <td><?php echo htmlspecialchars($msg['name']); ?></td>
            <td><?php echo htmlspecialchars($msg['email']); ?></td>
            <td><?php echo htmlspecialchars($msg['subject']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
            <td><?php echo $msg['created_at']; ?></td>
            <td>
              <button onclick="confirmDeletion(<?php echo $msg['id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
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
