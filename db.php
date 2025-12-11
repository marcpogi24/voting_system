<?php
$host = 'localhost';
$db = 'voting_system';
$user = 'root';   // default XAMPP
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
