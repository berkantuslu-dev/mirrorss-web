<?php
// Copy this file as db.php and fill in your own local database credentials.

$host = "localhost";
$dbname = "mirrorss";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
