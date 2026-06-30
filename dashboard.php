<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "database/db.php";

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$email = $_SESSION['email'];

/* ---------- Statistics ---------- */

// Total Files
$total = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM media WHERE user_id='$user_id'"));

// Images
$images = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM media
WHERE user_id='$user_id'
AND file_extension IN('jpg','jpeg','png','gif')"));

// Videos
$videos = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM media
WHERE user_id='$user_id'
AND file_extension='mp4'"));

// Audio
$audio = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM media
WHERE user_id='$user_id'
AND file_extension='mp3'"));

// PDF
$pdf = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM media
WHERE user_id='$user_id'
AND file_extension='pdf'"));

// Recent Uploads
$recent = mysqli_query($conn,
"SELECT *
FROM media
WHERE user_id='$user_id'
ORDER BY upload_date DESC
LIMIT 5");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard</title>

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

.header-box{

background:linear-gradient(135deg,#0d6efd,#6f42c1);

color:white;

padding:35px;

border-radius:18px;

margin-top:30px;

box-shadow:0 10px 30px rgba(0,0,0,.15);

}

.stat-card{

border:none;

border-radius:18px;

transition:.3s;

overflow:hidden;

}

.stat-card:hover{

transform:translateY(-8px);

box-shadow:0 12px 25px rgba(0,0,0,.15);

}

.stat-number{

font-size:42px;

font-weight:bold;

}

.action-btn{

width:100%;

margin-bottom:15px;

font-weight:600;

}

.table-card{

background:white;

padding:25px;

border-radius:18px;

box-shadow:0 5px 20px rgba(0,0,0,.1);

}

</style>

</head>

<body>

<nav class="navbar navbar-dark">

<div class="container">

<a class="navbar-brand fw-bold">

📁 Media Upload Web Application

</a>

<a href="logout.php"

class="btn btn-danger">

Logout

</a>

</div>

</nav>

<div class="container">

<div class="header-box">

<h2>

Welcome,

<?php echo $user_name; ?>

👋

</h2>

<p>

<?php echo $email; ?>

</p>

<p>

Manage and organize all your uploaded media files from one dashboard.

</p>

</div>

<div class="row mt-4">

<div class="col-lg-3 col-md-6 mb-4">

<div class="card stat-card bg-primary text-white">

<div class="card-body text-center">

<h5>Total Files</h5>

<div class="stat-number">

<?php echo $total['total']; ?>

</div>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card stat-card bg-success text-white">

<div class="card-body text-center">

<h5>Images</h5>

<div class="stat-number">

<?php echo $images['total']; ?>

</div>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card stat-card bg-warning">

<div class="card-body text-center">

<h5>Videos</h5>

<div class="stat-number">

<?php echo $videos['total']; ?>

</div>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card stat-card bg-info text-white">

<div class="card-body text-center">

<h5>Audio</h5>

<div class="stat-number">

<?php echo $audio['total']; ?>

</div>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card stat-card bg-danger text-white">

<div class="card-body text-center">

<h5>PDF Files</h5>

<div class="stat-number">

<?php echo $pdf['total']; ?>

</div>

</div>

</div>

</div>

</div>

<!-- Quick Actions -->

<div class="row">

    <div class="col-lg-3 col-md-6 mb-3">

        <a href="upload.php"
        class="btn btn-primary btn-lg action-btn">

            📤 Upload Media

        </a>

    </div>

    <div class="col-lg-3 col-md-6 mb-3">

        <a href="gallery.php"
        class="btn btn-success btn-lg action-btn">

            🖼 View Gallery

        </a>

    </div>

    <div class="col-lg-3 col-md-6 mb-3">

        <a href="profile.php"
        class="btn btn-warning btn-lg action-btn">

            👤 Profile

        </a>

    </div>

    <div class="col-lg-3 col-md-6 mb-3">

        <a href="logout.php"
        class="btn btn-danger btn-lg action-btn">

            🚪 Logout

        </a>

    </div>

</div>

<!-- Recent Uploads -->

<div class="table-card mt-4">

<h3 class="mb-4">

📂 Recent Uploads

</h3>

<table class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>#</th>

<th>File Name</th>

<th>Type</th>

<th>Size</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php

$count = 1;

if(mysqli_num_rows($recent) > 0){

while($row = mysqli_fetch_assoc($recent)){

?>

<tr>

<td>

<?php echo $count++; ?>

</td>

<td>

<?php echo $row['original_name']; ?>

</td>

<td>

<span class="badge bg-primary">

<?php echo strtoupper($row['file_extension']); ?>

</span>

</td>

<td>

<?php echo round($row['file_size']/1024,2); ?> KB

</td>

<td>

<?php echo date("d M Y", strtotime($row['upload_date'])); ?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="text-center text-muted">

No uploads yet.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>
<!-- Dashboard Tips -->

<div class="row mt-4">

    <div class="col-lg-8">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">📢 Dashboard Tips</h5>

            </div>

            <div class="card-body">

                <ul class="mb-0">

                    <li>📤 Upload Images, Videos, Audio and PDF files.</li>

                    <li>🖼 View all uploaded files in Gallery.</li>

                    <li>🔍 Search and filter files quickly.</li>

                    <li>📥 Download any uploaded file anytime.</li>

                    <li>🗑 Delete unwanted files permanently.</li>

                    <li>👤 View your profile information.</li>

                </ul>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card shadow border-0">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">📊 Account Summary</h5>

            </div>

            <div class="card-body">

                <p><strong>User:</strong><br>

                <?php echo $user_name; ?>

                </p>

                <p><strong>Email:</strong><br>

                <?php echo $email; ?>

                </p>

                <p><strong>Total Files:</strong>

                <?php echo $total['total']; ?>

                </p>

            </div>

        </div>

    </div>

</div>

<footer class="mt-5">

    <div class="card border-0 shadow">

        <div class="card-body text-center">

            <h5 class="text-primary">

                📁 Media Upload Web Application

            </h5>

            <p class="mb-1">

                DBMS Mini Project

            </p>

            <small class="text-muted">

                Developed using HTML, CSS, Bootstrap, JavaScript, PHP & MySQL

            </small>

            <hr>

            <small>

                © 2026 All Rights Reserved | Developed by Dharani

            </small>

        </div>

    </div>

</footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>