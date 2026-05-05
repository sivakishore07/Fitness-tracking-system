<?php
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
<style>

body{
    background: linear-gradient(135deg,#36d1dc,#5b86e5);
    font-family: Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 15px rgba(0,0,0,0.3);
    text-align:center;
}

table{
    border-collapse: collapse;
    width:100%;
}

th, td{
    padding:10px;
    border:1px solid #ccc;
}

th{
    background:#5b86e5;
    color:white;
}

tr:nth-child(even){
    background:#f2f2f2;
}

h2{
    margin-bottom:20px;
}

</style>
</head>

<body>

<div class="container">
<h2>User Workouts</h2>

<table>
<tr>
    <th>User ID</th>
    <th>Workout</th>
    <th>Duration (min)</th>
    <th>Calories</th>
    <th>Date</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM workout_log");

while($row = $res->fetch_assoc()){
    echo "<tr>
        <td>".$row['user_id']."</td>
        <td>".$row['workout']."</td>
        <td>".$row['duration']."</td>
        <td>".$row['calories']."</td>
        <td>".$row['date']."</td>
    </tr>";
}
?>

</table>

</div>

</body>
</html>
