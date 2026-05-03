<?php
session_start();
require_once 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    
    $query  = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

       
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];

            
            header("Location: Dashboard.html");
            exit();
        }
    }
    
    die("Login failed: Password or Email is incorrect.");
} else {
   
    header("Location: Dashboard.html");
    exit();
}
?>