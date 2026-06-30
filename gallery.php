<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "database/db.php";

$user_id = $_SESSION['user_id'];

$search = "";
$filter = "all";

$sql = "SELECT * FROM media WHERE user_id='$user_id'";

if(isset($_GET['search']) && $_GET['search']!=""){
    $search = mysqli_real_escape_string($conn,$_GET['search']);
    $sql .= " AND original_name LIKE '%$search%'";
}

if(isset($_GET['filter']) && $_GET['filter']!="all"){

    $filter = $_GET['filter'];

    switch($filter){

        case "image":
            $sql .= " AND file_extension IN('jpg','jpeg','png','gif')";
            break;

        case "video":
            $sql .= " AND file_extension='mp4'";
            break;

        case "audio":
            $sql .= " AND file_extension='mp3'";
            break;

        case "pdf":
            $sql .= " AND file_extension='pdf'";
            break;

    }

}

$sql .= " ORDER BY upload_date DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Media Gallery</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
font-family:'Poppins',sans-serif;
}

body{
background:#eef2f7;
}

.navbar{
background:linear-gradient(90deg,#0d6efd,#6610f2);
}

.search-box{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 5px 20px rgba(0,0,0,.1);
margin-bottom:30px;
}

.gallery-card{
border:none;
border-radius:15px;
overflow:hidden;
transition:.3s;
}

.gallery-card:hover{
transform:translateY(-8px);
box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.preview{
width:100%;
height:300px;
object-fit:contain;
background:#f8f9fa;
padding:10px;
}

.info-title{
font-weight:600;
font-size:20px;
margin-top:10px;
}

.info{
font-size:15px;
margin-bottom:8px;
}

.action-btn{
width:100%;
margin-bottom:8px;
}

.empty-box{
background:white;
padding:50px;
border-radius:15px;
text-align:center;
box-shadow:0 5px 20px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="#">

📁 Media Gallery

</a>

<div>

<a href="dashboard.php" class="btn btn-light">

Dashboard

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="search-box">

<form method="GET">

<div class="row g-3">

<div class="col-md-5">

<input
type="text"
name="search"
class="form-control"
placeholder="🔍 Search filename..."
value="<?php echo $search;?>">

</div>

<div class="col-md-4">

<select
name="filter"
class="form-select">

<option value="all" <?php if($filter=="all") echo "selected";?>>

All Files

</option>

<option value="image" <?php if($filter=="image") echo "selected";?>>

Images

</option>

<option value="video" <?php if($filter=="video") echo "selected";?>>

Videos

</option>

<option value="audio" <?php if($filter=="audio") echo "selected";?>>

Audio

</option>

<option value="pdf" <?php if($filter=="pdf") echo "selected";?>>

PDF

</option>

</select>

</div>

<div class="col-md-3">

<button
class="btn btn-primary w-100">

Search

</button>

</div>

</div>

</form>

</div>

<div class="row">

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

$file="uploads/".$row['stored_name'];

echo '<div class="col-lg-4 col-md-6 mb-4">';

echo '<div class="card gallery-card shadow">';

echo '<div class="card-body text-center">';
// IMAGE
if(in_array($row['file_extension'],['jpg','jpeg','png','gif'])){

    echo "<img src='$file'
    class='preview'
    alt='Image Preview'>";

}

// VIDEO
elseif($row['file_extension']=="mp4"){

    echo "<video class='preview' controls>

            <source src='$file'>

          </video>";

}

// AUDIO
elseif($row['file_extension']=="mp3"){

    echo "<div class='mt-5 mb-5'>";

    echo "<h1 style='font-size:70px;'>🎵</h1>";

    echo "<audio controls style='width:100%;'>

            <source src='$file'>

          </audio>";

    echo "</div>";

}

// PDF
elseif($row['file_extension']=="pdf"){

    echo "<div class='mt-5 mb-5'>";

    echo "<h1 style='font-size:90px;'>📄</h1>";

    echo "<a
    href='$file'
    target='_blank'
    class='btn btn-danger mt-3'>

    Open PDF

    </a>";

    echo "</div>";

}

// Unknown File
else{

    echo "<div class='mt-5 mb-5'>";

    echo "<h1 style='font-size:80px;'>📁</h1>";

    echo "<p>Preview Not Available</p>";

    echo "</div>";

}

echo "<hr>";

echo "<div class='info-title'>".$row['original_name']."</div>";

echo "<div class='info'>
<strong>Type :</strong>
".strtoupper($row['file_extension'])."
</div>";

echo "<div class='info'>
<strong>Size :</strong>
".round($row['file_size']/1024,2)." KB
</div>";

echo "<div class='info'>
<strong>Uploaded :</strong><br>
".$row['upload_date']."
</div>";

echo "<div class='d-grid gap-2 mt-3'>";

echo "<a
href='uploads/".$row['stored_name']."'
download
class='btn btn-success action-btn'>

📥 Download

</a>";

echo "<a
href='delete.php?id=".$row['id']."'
class='btn btn-danger action-btn'
onclick=\"return confirm('Are you sure you want to delete this file?')\">

🗑 Delete

</a>";

echo "</div>";

echo "</div>";

echo "</div>";

echo "</div>";
} // End of while loop

} else {

?>

<div class="col-12">

    <div class="empty-box">

        <h1 style="font-size:80px;">📂</h1>

        <h2>No Files Found</h2>

        <p class="text-muted">
            You haven't uploaded any files yet, or no files match your search.
        </p>

        <a href="upload.php" class="btn btn-primary btn-lg mt-3">
            📤 Upload Your First File
        </a>

    </div>

</div>

<?php

}

?>

</div>

</div>

<footer class="bg-dark text-white text-center py-3 mt-5">

    <div class="container">

        <p class="mb-0">
            © 2026 Media Upload Web Application | Developed by Dharani & Team
        </p>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>