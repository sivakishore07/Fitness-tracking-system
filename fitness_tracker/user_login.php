<?php
include 'config.php';
session_start();

if(isset($_POST['login'])){
$uid=$_POST['user_id'];
$pass=$_POST['password'];

$res=$conn->query("SELECT * FROM users WHERE user_id='$uid' AND password='$pass'");

if($res->num_rows>0){
$_SESSION['user']=$uid;
header("Location: user_dashboard.php");
}else{
echo "Invalid Login";
}
}
?>
