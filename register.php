<?php
require_once 'db.php';


if ($conn->connect_error) {
    die("CRITICAL_ERROR: Database connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    
    if ($password !== $confirm) {
        die("ERROR: Passwords do not match. System initialization aborted.");
    }

    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

   
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, username, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullname, $email, $username, $hashed_password);

   
    if ($stmt->execute()) {
        header("Location: Dashboard.html");
        exit();
        
        
    } else {
       
        if ($conn->errno == 1062) {
            echo "ERROR: Username or Email already exists in the grid.";
        } else {
            echo "SYSTEM_FAILURE: " . $stmt->error;
        }
    }

   
    $stmt->close();
    $conn->close();
}
?>