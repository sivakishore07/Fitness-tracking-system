<?php
include 'config.php';
session_start();

if(isset($_POST['login'])){
$u=$_POST['username'];
$p=$_POST['password'];

$res=$conn->query("SELECT * FROM admin WHERE username='$u' AND password='$p'");

if($res->num_rows>0){
header("Location: admin_dashboard.php");
}else{
echo "Invalid";
}
}
?>
