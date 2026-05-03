<?php
$SERVER_NAME = "localhost";
$DB_name = "neon_db";
$DB_user_name = "root";
$DB_user_password = "GL7jo@101";

$conn = mysqli_connect($SERVER_NAME, $DB_user_name, $DB_user_password, $DB_name);

if(!$conn){
    exit("Connection failed: ".mysqli_connect_error());
}
// Removed the 'echo' from here to allow redirects to work
?>