<?php
session_start();
include "database/db.php";

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['email'] = $user['email'];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "<div class='alert alert-danger'>Incorrect Password!</div>";
        }

    } else {
        $message = "<div class='alert alert-danger'>Email Not Found!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Login</h3>

</div>

<div class="card-body">

<?php
echo $message;

if(isset($_GET['registered'])){
    echo "<div class='alert alert-success'>Registration Successful. Please Login.</div>";
}
?>

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
class="form-control"
name="email"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
class="form-control"
name="password"
required>

</div>

<button
class="btn btn-success w-100"
name="login">

Login

</button>

</form>

<hr>

<a href="register.php">

Create New Account

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>