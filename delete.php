<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$id = $_SESSION['user_id'];

$sql = "DELETE FROM users WHERE id='$id'";
$result = $conn->query($sql);

if ($result == true) {
    session_destroy();
    header("Location: login.html");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error . "<br><br>";
    echo "<a href='dashboard.php'>Back</a>";
}

$conn->close();
?>
