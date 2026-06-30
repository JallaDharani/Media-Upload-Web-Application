<?php
session_start();

if(!isset($_SESSION['user_id'])){
header("Location:login.php");
exit();
}

include "database/db.php";

$user_id=$_SESSION['user_id'];

$result=mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");

$user=mysqli_fetch_assoc($result);

$total=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM media WHERE user_id='$user_id'"));
?>

<!DOCTYPE html>
<html>

<head>

<title>Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>User Profile</h3>

</div>

<div class="card-body">

<h4>Name:</h4>

<p><?php echo $user['name']; ?></p>

<h4>Email:</h4>

<p><?php echo $user['email']; ?></p>

<h4>Total Uploads:</h4>

<p><?php echo $total['total']; ?></p>

<a href="dashboard.php" class="btn btn-primary">

Dashboard

</a>

</div>

</div>

</div>

</body>

</html>