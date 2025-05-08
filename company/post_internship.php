<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'company') {
  header("Location: " . BASE_URL . "company/login.php");
  exit();
}
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Sanitize inputs
  $title         = mysqli_real_escape_string($conn, $_POST['title']);
  $description   = mysqli_real_escape_string($conn, $_POST['description']);
  
  // Qualifications: if "Other", use custom input; otherwise, use selected value
  if ($_POST['qualifications'] === "Other") {
      $qualifications = mysqli_real_escape_string($conn, trim($_POST['customQualification']));
  } else {
      $qualifications = mysqli_real_escape_string($conn, $_POST['qualifications']);
  }
  
  // Mode of Internship
  $mode_of_internship = mysqli_real_escape_string($conn, $_POST['mode_of_internship']);
  
  $location      = mysqli_real_escape_string($conn, $_POST['location']);
  $stipend       = mysqli_real_escape_string($conn, $_POST['stipend']);
  $duration      = mysqli_real_escape_string($conn, $_POST['duration']);
  $requirements  = mysqli_real_escape_string($conn, $_POST['requirements']);
  $availableVacancies = mysqli_real_escape_string($conn, $_POST['available_vacancies']); // New field
  $expiry_date   = mysqli_real_escape_string($conn, $_POST['expiry_date']);
  $company_id    = $_SESSION['user_id'];

  // Insert into internships table (make sure the table has columns: qualifications, mode_of_internship, available_vacancies, expiry_date)
  $query = "INSERT INTO internships (title, description, qualifications, location, stipend, duration, requirements, mode_of_internship, available_vacancies, expiry_date, company_id)
            VALUES ('$title', '$description', '$qualifications', '$location', '$stipend', '$duration', '$requirements', '$mode_of_internship', '$availableVacancies', '$expiry_date', '$company_id')";
            
  if ($conn->query($query)) {
      $success = "Internship posted successfully.";
  } else {
      $error = "Failed to post internship. Please try again.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Post Internship</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS and Custom CSS -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    .card-custom {
      margin-top: 50px;
      border: none;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .card-header-custom {
      background-color: #007bff;
      color: #fff;
      font-size: 1.5rem;
      text-align: center;
    }
    .btn-custom {
      background-color: #007bff;
      color: #fff;
      border: none;
    }
    .btn-custom:hover {
      background-color: #0056b3;
      color: #fff;
    }
    .form-control {
      border-radius: 0;
    }
    .card-body {
      padding: 30px;
    }
    label {
      font-weight: 600;
    }
    /* Hide the custom qualification input initially */
    #customQualificationGroup {
      display: none;
    }
  </style>
</head>
<body>
  <?php include(__DIR__ . '/../includes/header.php'); ?>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="card card-custom">
          <div class="card-header card-header-custom">
            Post a New Internship
          </div>
          <div class="card-body">
            <?php 
              if (isset($success)) {
                echo '<div class="alert alert-success">' . $success . '</div>';
              }
              if (isset($error)) {
                echo '<div class="alert alert-danger">' . $error . '</div>';
              }
            ?>
            <form action="post_internship.php" method="POST">
              <!-- Internship Title -->
              <div class="form-group">
                <label for="title">Internship Title</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="Enter internship title" required>
              </div>
              <!-- Internship Description -->
              <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4" class="form-control" placeholder="Enter internship description" required></textarea>
              </div>
              <!-- Qualifications Dropdown -->
              <div class="form-group">
                <label for="qualifications">Qualifications</label>
                <select name="qualifications" id="qualifications" class="form-control" required>
                  <option value="">Select a Qualification</option>
                  <option value="BSc Computer Science">BSc Computer Science</option>
                  <option value="BCA">BCA</option>
                  <option value="MSc Computer Science">MSc Computer Science</option>
                  <option value="Engineering">Engineering</option>
                  <option value="MCA">MCA</option>
                  <option value="BBA">BBA</option>
                  <option value="MBA">MBA</option>
                  <option value="MPhil">MPhil</option>
                  <option value="Other">Other</option>
                </select>
              </div>
              <!-- Custom Qualification Text Field (hidden initially) -->
              <div class="form-group" id="customQualificationGroup">
                <label for="customQualification">Please Specify</label>
                <input type="text" name="customQualification" id="customQualification" class="form-control" placeholder="Enter your qualification">
              </div>
              <!-- Mode of Internship Dropdown -->
              <div class="form-group">
                <label for="mode_of_internship">Mode of Internship</label>
                <select name="mode_of_internship" id="mode_of_internship" class="form-control" required>
                  <option value="">Select Mode</option>
                  <option value="Online">Online</option>
                  <option value="Offline">Offline</option>
                  <option value="Hybrid">Hybrid</option>
                </select>
              </div>
              <!-- Location -->
              <div class="form-group">
                <label for="location">Location</label>
                <input type="text" name="location" id="location" class="form-control" placeholder="Enter location" required>
              </div>
              <!-- Stipend -->
              <div class="form-group">
                <label for="stipend">Stipend</label>
                <input type="text" name="stipend" id="stipend" class="form-control" placeholder="Enter stipend details (if any)">
              </div>
              <!-- Duration -->
              <div class="form-group">
                <label for="duration">Duration</label>
                <input type="text" name="duration" id="duration" class="form-control" placeholder="Enter internship duration (e.g., 3 months)" required>
              </div>
              <!-- Requirements -->
              <div class="form-group">
                <label for="requirements">Requirements / Skills</label>
                <textarea name="requirements" id="requirements" rows="3" class="form-control" placeholder="List any specific requirements or skills"></textarea>
              </div>
              <!-- Available Vacancies -->
              <div class="form-group">
                <label for="available_vacancies">Available Vacancies</label>
                <input type="number" name="available_vacancies" id="available_vacancies" class="form-control" placeholder="Enter number of vacancies" required min="1">
              </div>
              <!-- Expiry Date -->
              <div class="form-group">
                <label for="expiry_date">Expiry Date</label>
                <input type="date" name="expiry_date" id="expiry_date" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-custom btn-block">Post Internship</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include(__DIR__ . '/../includes/footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script>
    // Listen for changes on the qualifications dropdown
    $('#qualifications').on('change', function() {
      if ($(this).val() === 'Other') {
        $('#customQualificationGroup').show();
        $('#customQualification').attr('required', true);
      } else {
        $('#customQualificationGroup').hide();
        $('#customQualification').removeAttr('required');
      }
    });
  </script>
</body>
</html>
