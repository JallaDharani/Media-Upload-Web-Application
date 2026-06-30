<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "database/db.php";

$message = "";

if(isset($_POST['upload'])){

    if(isset($_FILES['media']) && $_FILES['media']['error']==0){

        $user_id=$_SESSION['user_id'];

        $original_name=$_FILES['media']['name'];

        $tmp_name=$_FILES['media']['tmp_name'];

        $size=$_FILES['media']['size'];

        $extension=strtolower(pathinfo($original_name,PATHINFO_EXTENSION));

        $allowed=["jpg","jpeg","png","gif","mp4","mp3","pdf"];

        if(in_array($extension,$allowed)){

            $stored_name=time()."_".$original_name;

            $destination="uploads/".$stored_name;

            if(move_uploaded_file($tmp_name,$destination)){

                $type=$_FILES['media']['type'];

                $sql="INSERT INTO media
                (user_id,original_name,stored_name,file_type,file_extension,file_size)
                VALUES
                ('$user_id','$original_name','$stored_name','$type','$extension','$size')";

                if(mysqli_query($conn,$sql)){

                    $message="<div class='alert alert-success'>File Uploaded Successfully.</div>";

                }else{

                    $message="<div class='alert alert-danger'>Database Error.</div>";

                }

            }else{

                $message="<div class='alert alert-danger'>Upload Failed.</div>";

            }

        }else{

            $message="<div class='alert alert-warning'>
            Only JPG, PNG, GIF, MP4, MP3 and PDF allowed.
            </div>";

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Upload File</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Upload Media</h3>

</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Select File</label>

<input
type="file"
class="form-control"
name="media"
required>

</div>

<button
class="btn btn-primary"
name="upload">

Upload

</button>

<a href="dashboard.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>