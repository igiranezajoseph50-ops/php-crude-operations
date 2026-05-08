<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $user = $_POST['username'];
    $role = $_POST['role'];
    $pass = $_POST['password'];

   
    $check = "SELECT * FROM users WHERE username='$user' OR email='$email'";
    $result = $conn->query($check);
    
    if ($result->num_rows > 0) {
        echo "Username or email already taken.<br><br>";
        echo "<a href='signup.html'>Back</a>";
    } else {
        $sql = "INSERT INTO users (firstname, lastname, email, username, role, password) 
                VALUES ('$fname', '$lname', '$email', '$user', '$role', '$pass')";
        
        $insert = $conn->query($sql);

        if ($insert == true) {
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['username'] = $user;
            $_SESSION['role'] = $role;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error . "<br><br>";
            echo "<a href='signup.html'>Back</a>";
        }
    }

    $conn->close();
}
?>
