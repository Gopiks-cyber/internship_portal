<?php
// includes/header.php
if (!defined('BASE_URL')) {
    include_once(__DIR__ . '/../config.php');
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="<?php echo BASE_URL; ?>index.php">Internship Portal</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" 
          data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
          aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
       <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>index.php">Home</a></li>
       <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>about.php">About</a></li>
       <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>faq.php">FAQ</a></li>
       <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>
       <?php if (isset($_SESSION['user_id'])): ?>
           <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>logout.php">Logout</a></li>
       <?php else: ?>
           <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>student/login.php">Student Login</a></li>
           <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>company/login.php">Company Login</a></li>
           <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>admin/login.php">Admin Login</a></li>
       <?php endif; ?>
    </ul>
  </div>
</nav>
