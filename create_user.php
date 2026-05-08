<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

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
        echo "<a href='create_user.php'>Back</a>";
    } else {
        $sql = "INSERT INTO users (firstname, lastname, email, username, role, password)
                VALUES ('$fname', '$lname', '$email', '$user', '$role', '$pass')";

        $insert = $conn->query($sql);

        if ($insert == true) {
            echo "New user created successfully.<br><br>";
            echo "<a href='create_user.php'>Create another user</a><br><br>";
            echo "<a href='dashboard.php'>Back to dashboard</a>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error . "<br><br>";
            echo "<a href='create_user.php'>Back</a>";
        }
    }

    $conn->close();
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ACADEMIA // CREATE USER</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=VT323&display=swap');
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}
body {
    min-height: 100vh;
    background: #0a0a0a;
    color: #00f0ff;
    font-family: 'VT323', monospace;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
}
.grid-bg {
    position: fixed;
    inset: 0;
    background-image:
        linear-gradient(rgba(0, 240, 255, 0.07) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0, 240, 255, 0.07) 1px, transparent 1px);
    background-size: 50px 50px;
}
.card {
    position: relative;
    width: 100%;
    max-width: 560px;
    background: #0d0d1a;
    border: 1px solid rgba(0, 240, 255, 0.3);
    padding: 36px;
}
h2 {
    text-align: center;
    font-size: 2.2rem;
    letter-spacing: 4px;
    margin-bottom: 28px;
    text-shadow: 0 0 10px #00f0ff, 0 0 20px #ff00aa;
}
.row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}
.field {
    margin-bottom: 16px;
}
label {
    display: block;
    margin-bottom: 6px;
    color: rgba(0, 240, 255, 0.75);
    letter-spacing: 2px;
}
input,
select {
    width: 100%;
    background: rgba(0, 240, 255, 0.04);
    border: 1px solid rgba(0, 240, 255, 0.25);
    color: #00f0ff;
    font-family: 'VT323', monospace;
    font-size: 1.2rem;
    padding: 12px;
    outline: none;
}
input:focus,
select:focus {
    border-color: #ff00aa;
}
option {
    background: #0d0d1a;
}
.actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 24px;
}
.btn {
    display: block;
    text-align: center;
    background: transparent;
    border: 1px solid #00f0ff;
    color: #00f0ff;
    font-family: 'VT323', monospace;
    font-size: 1.1rem;
    letter-spacing: 2px;
    padding: 12px;
    text-decoration: none;
    cursor: pointer;
}
.btn:hover {
    border-color: #ff00aa;
    color: #ff00aa;
}
</style>
</head>
<body>
<div class="grid-bg"></div>
<div class="card">
<h2>CREATE NEW USER</h2>
<form action="create_user.php" method="POST">
<div class="row">
<div class="field">
<label>FIRST NAME</label>
<input type="text" name="fname" required>
</div>
<div class="field">
<label>LAST NAME</label>
<input type="text" name="lname" required>
</div>
</div>
<div class="field">
<label>EMAIL</label>
<input type="email" name="email" required>
</div>
<div class="field">
<label>USERNAME</label>
<input type="text" name="username" required>
</div>
<div class="field">
<label>ROLE</label>
<select name="role" required>
<option value="">SELECT ROLE</option>
<option value="admin">ADMIN</option>
<option value="teacher">TEACHER</option>
<option value="student">STUDENT</option>
</select>
</div>
<div class="field">
<label>PASSWORD</label>
<input type="password" name="password" required>
</div>
<div class="actions">
<input class="btn" type="submit" value="CREATE USER">
<a class="btn" href="dashboard.php">BACK</a>
</div>
</form>
</div>
</body>
</html>
<?php
}
?>
