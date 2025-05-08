<?php
session_start();
require_once('config.php');  // Include the config file to define BASE_URL
session_destroy();
header("Location: " . BASE_URL . "index.php");
exit();
?>
