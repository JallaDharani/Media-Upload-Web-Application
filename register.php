<?php
include "database/db.php";

$message = "";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password != $confirm){
        $message = "<div class='alert alert-danger'>Passwords do not match.</div>";
    }
    else{

        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check)>0){

            $message="<div class='alert alert-warning'>Email already exists.</div>";

        }else{

            $hash=password_hash($password,PASSWORD_DEFAULT);

            $sql="INSERT INTO users(name,email,password)
                  VALUES('$name','$email','$hash')";

            if(mysqli_query($conn,$sql)){

                header("Location: login.php?registered=1");
                exit();

            }else{

                $message="<div class='alert alert-danger'>Registration Failed.</div>";

            }

        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Create Account</h3>

</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label>Name</label>

<input type="text"
class="form-control"
name="name"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
class="form-control"
name="email"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
class="form-control"
name="password"
required>

</div>

<div class="mb-3">

<label>Confirm Password</label>

<input type="password"
class="form-control"
name="confirm_password"
required>

</div>

<button
class="btn btn-primary w-100"
name="register">

Register

</button>

</form>

<hr>

Already have an account?

<a href="login.php">

Login

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>