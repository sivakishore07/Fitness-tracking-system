<?php
include 'config.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name=$_POST['name'];
$user_id=$_POST['user_id'];
$pass=$_POST['password'];
$weight=$_POST['weight'];
$height=$_POST['height'];

$bmi=$weight/(($height/100)*($height/100));

$conn->query("INSERT INTO users(name,user_id,password,weight,height,bmi)
VALUES('$name','$user_id','$pass','$weight','$height','$bmi')");

echo "Registered Successfully <br>";
echo "<a href='index.html'>Go Home</a>";
}
?>
