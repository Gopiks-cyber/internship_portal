<?php
// config.php
define('BASE_URL', 'http://localhost/internship_portal/');

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "internship_portal";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
