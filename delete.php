<?php
session_start();
include "dbconnection.php";

if (!isset($_SESSION['u_id'])) {
    header("Location: login.php");
    exit();
}


$uid = $_SESSION['u_id'];

if (isset($_GET['id'])) {

   
    $id = $_GET['id'];
    $query = "DELETE FROM list WHERE id=$id AND uid=$uid";

    if(mysqli_query($conn,$query)){
        header("Location: home.php");
        exit();
    }
}
?>