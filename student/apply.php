<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}
require_once '../config.php';
$user_id = $_SESSION['user_id'];

// Process application submission for a specific internship
if (isset($_GET['internship_id'])) {
    $internship_id = intval($_GET['internship_id']);
    // Check if already applied
    $checkQuery = "SELECT * FROM applications WHERE internship_id='$internship_id' AND student_id='$user_id'";
    $checkResult = $conn->query($checkQuery);
    if ($checkResult->num_rows > 0) {
        $message = "You have already applied for this internship.";
    } else {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['cv'])) {
            $cv = $_FILES['cv'];
            $target_dir = "../uploads/cvs/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $target_file = $target_dir . basename($cv['name']);
            if (move_uploaded_file($cv['tmp_name'], $target_file)) {
                $cv_path = basename($cv['name']);
                $insertQuery = "INSERT INTO applications (internship_id, student_id, cv, status)
                                VALUES ('$internship_id', '$user_id', '$cv_path', 'pending')";
                if ($conn->query($insertQuery)) {
                    $message = "Application submitted successfully.";
                } else {
                    $message = "Failed to submit application.";
                }
            } else {
                $message = "Failed to upload CV.";
            }
        }
    }
}

// Build filter conditions based on GET parameters
$where = " WHERE i.expiry_date >= CURDATE()";
if (isset($_GET['qualification']) && $_GET['qualification'] != 'all' && !empty($_GET['qualification'])) {
    $qual = mysqli_real_escape_string($conn, $_GET['qualification']);
    $where .= " AND i.qualifications = '$qual'";
}
if (isset($_GET['location']) && $_GET['location'] != 'all' && !empty($_GET['location'])) {
    $loc = mysqli_real_escape_string($conn, $_GET['location']);
    $where .= " AND i.location = '$loc'";
}
if (isset($_GET['duration']) && $_GET['duration'] != 'all' && !empty($_GET['duration'])) {
    $dur = mysqli_real_escape_string($conn, $_GET['duration']);
    $where .= " AND i.duration = '$dur'";
}
if (isset($_GET['mode_of_internship']) && $_GET['mode_of_internship'] != 'all' && !empty($_GET['mode_of_internship'])) {
    $mode = mysqli_real_escape_string($conn, $_GET['mode_of_internship']);
    $where .= " AND i.mode_of_internship = '$mode'";
}

// Append ordering by qualifications, location, and duration (all ascending)
$orderBy = " ORDER BY i.qualifications ASC, i.location ASC, i.duration ASC";

// Final query to retrieve internships
$query = "SELECT i.*, u.name as company_name 
          FROM internships i 
          JOIN users u ON i.company_id = u.id " . $where . $orderBy;
$internshipsResult = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Apply for Internship</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    /* Filter Form styling */
    .filter-form {
      margin: 20px 0;
      padding: 15px;
      background: #f8f9fa;
      border: 1px solid #ddd;
      border-radius: 5px;
    }
    .filter-form label {
      font-weight: 600;
    }
    /* Terms Modal styling remains as before */
    .terms-content {
      max-height: 300px;
      overflow-y: auto;
      padding: 10px;
      border: 1px solid #ddd;
      background: #f9f9f9;
      border-radius: 5px;
    }
    .modal-body {
      font-size: 14px;
    }
    .checkbox-container {
      display: flex;
      align-items: center;
      margin-top: 10px;
    }
    .checkbox-container input {
      margin-right: 10px;
    }
  </style>
</head>
<body>
  <?php include('../includes/header.php'); ?>
  <div class="container">
    <!-- Filter Form -->
    <h2 class="mt-5">Filter Internships</h2>
    <form action="apply.php" method="GET" class="filter-form">
      <div class="row">
        <div class="col-md-3">
          <label for="qualification">Qualification</label>
          <select name="qualification" id="qualification" class="form-control">
            <option value="all">All Qualifications</option>
            <?php
            $qualQuery = "SELECT DISTINCT qualifications FROM internships ORDER BY qualifications ASC";
            $qualResult = $conn->query($qualQuery);
            while ($q = $qualResult->fetch_assoc()):
              ?>
              <option value="<?php echo htmlspecialchars($q['qualifications']); ?>"><?php echo htmlspecialchars($q['qualifications']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label for="location">Location</label>
          <select name="location" id="location" class="form-control">
            <option value="all">All Locations</option>
            <?php
            $locQuery = "SELECT DISTINCT location FROM internships ORDER BY location ASC";
            $locResult = $conn->query($locQuery);
            while ($l = $locResult->fetch_assoc()):
              ?>
              <option value="<?php echo htmlspecialchars($l['location']); ?>"><?php echo htmlspecialchars($l['location']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label for="duration">Duration</label>
          <select name="duration" id="duration" class="form-control">
            <option value="all">All Durations</option>
            <?php
            $durQuery = "SELECT DISTINCT duration FROM internships ORDER BY duration ASC";
            $durResult = $conn->query($durQuery);
            while ($d = $durResult->fetch_assoc()):
              ?>
              <option value="<?php echo htmlspecialchars($d['duration']); ?>"><?php echo htmlspecialchars($d['duration']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label for="mode_of_internship">Mode of Internship</label>
          <select name="mode_of_internship" id="mode_of_internship" class="form-control">
            <option value="all">All Modes</option>
            <option value="Online">Online</option>
            <option value="Offline">Offline</option>
            <option value="Hybrid">Hybrid</option>
          </select>
        </div>
      </div>
      <div class="row mt-3">
        <div class="col-md-12 text-center">
          <button type="submit" class="btn btn-primary">Apply Filters</button>
        </div>
      </div>
    </form>

    <!-- Internship Listings -->
    <h2 class="mt-5">Available Internships</h2>
    <?php if (isset($message)) { echo '<div class="alert alert-info">'.$message.'</div>'; } ?>
    <?php while ($row = $internshipsResult->fetch_assoc()): ?>
      <div class="card my-3">
        <div class="card-body">
          <h4 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h4>
          <p class="card-text"><?php echo htmlspecialchars($row['description']); ?></p>
          <p><strong>Qualification:</strong> <?php echo htmlspecialchars($row['qualifications']); ?></p>
          <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
          <p><strong>Duration:</strong> <?php echo htmlspecialchars($row['duration']); ?></p>
          <p><strong>Mode:</strong> <?php echo htmlspecialchars($row['mode_of_internship']); ?></p>
          <p><strong>Company:</strong> <?php echo htmlspecialchars($row['company_name']); ?></p>
          <p><strong>Expiry Date:</strong> <?php echo htmlspecialchars($row['expiry_date']); ?></p>
          <?php 
            $internship_id = $row['id'];
            $checkQuery = "SELECT * FROM applications WHERE internship_id='$internship_id' AND student_id='$user_id'";
            $checkResult = $conn->query($checkQuery);
            if ($checkResult->num_rows > 0):
          ?>
              <p class="text-success font-weight-bold">Applied Already</p>
          <?php else: ?>
              <a class="btn btn-primary" data-toggle="collapse" href="#applyForm<?php echo $row['id']; ?>" role="button">
                Apply Now
              </a>
              <div class="collapse mt-3" id="applyForm<?php echo $row['id']; ?>">
                <form action="apply.php?internship_id=<?php echo $row['id']; ?>" method="POST" enctype="multipart/form-data">
                  <input type="hidden" name="internship_id" value="<?php echo $row['id']; ?>">
                  <div class="form-group">
                    <label>Upload CV</label>
                    <input type="file" name="cv" class="form-control-file" required>
                  </div>
                  <!-- Instead of immediate submission, trigger the Terms modal -->
                  <button type="button" class="btn btn-success" onclick="showTermsModal(this.form)">Submit Application</button>
                </form>
              </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Terms and Conditions Modal -->
  <div class="modal fade" id="termsModal" tabindex="-1" role="dialog" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="terms-content">
            <h6>1. Application Process</h6>
            <p>By submitting your application, you agree to provide accurate and truthful information regarding your qualifications and experience.</p>
            <h6>2. Selection & Approval</h6>
            <p>Internship applications are subject to review by the respective company. Approval is not guaranteed.</p>
            <h6>3. Privacy & Data Usage</h6>
            <p>Your personal information and CV will be shared only with the company offering the internship. We do not sell or misuse your data.</p>
            <h6>4. Code of Conduct</h6>
            <p>You must abide by professional conduct, including punctuality and integrity, if selected.</p>
            <h6>5. No Employment Guarantee</h6>
            <p>Submitting an application does not guarantee a job offer; it is an opportunity to gain experience.</p>
          </div>
          <div class="checkbox-container">
            <input type="checkbox" id="acceptTerms">
            <label for="acceptTerms">I agree to the Terms and Conditions</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" onclick="submitForm()">Agree & Submit</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script>
    var formToSubmit = null;
    function showTermsModal(form) {
      formToSubmit = form;
      // Reset the checkbox each time the modal is shown
      document.getElementById("acceptTerms").checked = false;
      $("#termsModal").modal("show");
    }
    function submitForm() {
      if (document.getElementById("acceptTerms").checked) {
        $("#termsModal").modal("hide");
        formToSubmit.submit();
      } else {
        alert("Please accept the Terms and Conditions before submitting.");
      }
    }
  </script>
</body>
</html>
