<?php
// 1. Database connection (Ensure db.php has no 'echo' statements)
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
   
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    
    if ($password !== $confirm) {
       
        header("Location: signup.html?error=password_mismatch");
        exit();
    }

   
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

 
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, username, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullname, $email, $username, $hashed_password);

 
    if ($stmt->execute()) {
        
        header("Location: Dashboard.html");
        exit();
    } else {
      
        if ($conn->errno == 1062) {
            header("Location: signup.html?error=exists");
        } else {
            header("Location: signup.html?error=system_failure");
        }
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>