<?php

session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $user_id   = $_SESSION['user_id'];
    $fullname  = trim($_POST['fullname']);
    $email     = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $username  = trim($_POST['username']);

    try {
        $stmt = $pdo->prepare("UPDATE users SET fullname = ?, email = ?, username = ? WHERE id = ?");
        $stmt->execute([$fullname, $email, $username, $user_id]);

        $_SESSION['fullname'] = $fullname;
        $_SESSION['email']    = $email;
        $_SESSION['username'] = $username;

        $_SESSION['success'] = "Profile updated successfully.";
        header("Location: dashboard.php");
        exit();

    } catch (PDOException $e) {
        $_SESSION['error'] = "Update failed.";
        header("Location: dashboard.php");
        exit();
    }
}
?>