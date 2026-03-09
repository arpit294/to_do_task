<?php
session_start();
include "dbconnection.php";

if (!isset($_SESSION['u_id'])) {
    header("Location: login.php");
    exit();
}



$id = $_GET['id'];

$query = "SELECT * FROM list WHERE id = $id";
$result = mysqli_query($conn,$query);
$row = mysqli_fetch_assoc($result);

$_SESSION['title'] = $row['title'];
$_SESSION['Description'] = $row['Description'];
$_SESSION['due_date'] = $row['due_date'];
$_SESSION['status'] = $row['status'];

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $Description = $_POST['Description'];
    $due_date = $_POST['due_date'];
    $status = $_POST['status'];

    $valid = true;


    

    if (empty($title)) {
        $_SESSION['titleErr'] = "Title must be filled out!";
        $valid = false;
    } else {
        $_SESSION['titleErr'] = "";
    }

    if (empty($due_date)) {
        $_SESSION['due_dateErr'] = "Due date must be filled out!";
        $valid = false;
    } else {
        $_SESSION['due_dateErr'] = "";
    }

    if ($valid) {
        $query = "UPDATE list SET title = '$title', Description = '$Description', due_date = '$due_date', status = '$status' WHERE id = $id";

        $result = mysqli_query($conn, $query);

        if ($result) {
            header("Location:home.php");
            exit();
        }
    }

    if(!$valid) {
        header('Location:edit.php');
        exit();
    }
}


?>