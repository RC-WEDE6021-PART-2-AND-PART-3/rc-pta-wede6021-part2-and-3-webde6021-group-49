<?php
session_start();
include("db_connect.php");
$user= $_POST['email'] ?? '';     
$pass = $_POST['password'] ?? '';
$sql = "SELECT * FROM users WHERE email='$user' AND pass='$pass'";
$sql1 = "SELECT * FROM users WHERE email='$user'and pass='$pass' and admin=1";
$results = mysqli_query($conn, $sql);
if (mysqli_num_rows($results) == 1) {
    if(mysqli_num_rows(mysqli_query($conn, $sql1)) == 1){
        $_SESSION['admin'] = true;
    }
    $_SESSION['user'] = $user; 
    header("Location: dashboard.php");
    exit();

} else {
    print("Invalid password or invalid username");
}
?>