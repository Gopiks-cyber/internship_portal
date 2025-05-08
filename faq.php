<?php
session_start();
include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FAQ</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Include Bootstrap CSS and custom styles -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    .section-title {
      font-size: 2.5rem;
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
    }
    .card-header button {
      text-decoration: none;
      font-size: 1.1rem;
      font-weight: 500;
    }
  </style>
</head>
<body>
  <?php include('includes/header.php'); ?>
  <div class="container mt-5">
    <h2 class="section-title">Frequently Asked Questions</h2>
    <div class="accordion" id="faqAccordion">
      <!-- FAQ Item 1 -->
      <div class="card">
        <div class="card-header" id="faqHeadingOne">
          <h2 class="mb-0">
            <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#faqCollapseOne" aria-expanded="true" aria-controls="faqCollapseOne">
              How do I apply for an internship?
            </button>
          </h2>
        </div>
        <div id="faqCollapseOne" class="collapse show" aria-labelledby="faqHeadingOne" data-parent="#faqAccordion">
          <div class="card-body">
            To apply for an internship, simply register as a student, log in, and navigate to the "Apply for Internship" section.
          </div>
        </div>
      </div>
      <!-- FAQ Item 2 -->
      <div class="card">
        <div class="card-header" id="faqHeadingTwo">
          <h2 class="mb-0">
            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#faqCollapseTwo" aria-expanded="false" aria-controls="faqCollapseTwo">
              How do companies post internships?
            </button>
          </h2>
        </div>
        <div id="faqCollapseTwo" class="collapse" aria-labelledby="faqHeadingTwo" data-parent="#faqAccordion">
          <div class="card-body">
            Companies can register, log in, and use the "Post Internship" feature available on their dashboard.
          </div>
        </div>
      </div>
      <!-- FAQ Item 3 -->
      <div class="card">
        <div class="card-header" id="faqHeadingThree">
          <h2 class="mb-0">
            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#faqCollapseThree" aria-expanded="false" aria-controls="faqCollapseThree">
              What is the process for reviewing applications?
            </button>
          </h2>
        </div>
        <div id="faqCollapseThree" class="collapse" aria-labelledby="faqHeadingThree" data-parent="#faqAccordion">
          <div class="card-body">
            Companies can view, accept, or reject applications directly from their dashboard after logging in.
          </div>
        </div>
      </div>
      <!-- Add additional FAQ items as needed -->
    </div>
  </div>
  <?php include('includes/footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
