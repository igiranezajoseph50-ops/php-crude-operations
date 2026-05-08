<?php
$servername = "localhost";
$username = "root";
$password = "GL7jo@101";
$dbname = "neon_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    exit("Connection failed: " . $conn->connect_error);
}
?>
