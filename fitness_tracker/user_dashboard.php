<?php
include 'config.php';
session_start();

$uid = $_SESSION['user'];

$res = $conn->query("SELECT * FROM users WHERE user_id='$uid'");
$user = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<style>

body{
    margin:0;
    padding:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#667eea,#764ba2);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    background:white;
    padding:40px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 0 20px rgba(0,0,0,0.3);
    width:350px;
}

h2{
    color:#333;
}

.bmi{
    margin:15px 0;
    font-size:18px;
    color:#555;
}

.button{
    display:block;
    margin-top:20px;
    padding:12px;
    background:#667eea;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
}

.button:hover{
    background:#5a67d8;
}

</style>
</head>

<body>

<div class="container">

<h2>Welcome <?php echo $user['name']; ?> 👋</h2>

<div class="bmi">
BMI: <b><?php echo round($user['bmi'],2); ?></b>
</div>

<?php
if($user['bmi'] < 18.5){
    echo "<p style='color:orange;'>You are underweight ⚠️</p>";
}
elseif($user['bmi'] < 25){
    echo "<p style='color:green;'>You are healthy ✅</p>";
}
else{
    echo "<p style='color:red;'>You need to reduce weight 🔥</p>";
}
?>

<a href="workout.html" class="button">Start Workout</a>

</div>

</body>
</html>
