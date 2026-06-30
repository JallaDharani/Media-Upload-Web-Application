<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "database/db.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $user_id = $_SESSION['user_id'];

    $sql = "SELECT * FROM media
            WHERE id='$id'
            AND user_id='$user_id'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)==1){

        $row = mysqli_fetch_assoc($result);

        $file = "uploads/".$row['stored_name'];

        if(file_exists($file)){
            unlink($file);
        }

        mysqli_query($conn,"DELETE FROM media WHERE id='$id'");

    }

}

header("Location: gallery.php");
exit();
?>