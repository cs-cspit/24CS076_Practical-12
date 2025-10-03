<?php
$host = "localhost";
$user = "root";   // XAMPP default user
$pass = "";       // empty unless you set a password
$db   = "srujal12";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
