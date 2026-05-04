<?php
session_start();
include("db_connect.php");
$fullname=$_POST['fullname'];
$username=$_POST['username'];
$email=$_POST['email'];
$password=$_POST['password'];
$confirmpass=$_POST['confirm_password'];
$sql = "INSERT INTO users (fullname, username, email,pass) values ('$fullname','$username','$email','$password')";
if($confirmpass==$password){
    echo $fullname. $username;
    if(mysqli_query($conn,$sql)===true){
        header("Location: dashboard.php");
           $_SESSION['user'] = $user; 
    }else{
        echo "Error: " . $sql . "<br>" . $conn->error;
        header("Location: create-Acc.php");
    }

}else{
    echo "Password does not match";
    header("Location: create-Acc.php");
}
?>