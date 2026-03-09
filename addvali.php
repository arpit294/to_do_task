<?php
session_start();
include "dbconnection.php";

if (!isset($_SESSION['u_id'])) {
    header("Location: login.php");
    exit();
}


$uid = $_SESSION['u_id'];

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $due_date = $_POST['due_date'];
    $status = $_POST['status'];

    $_SESSION['title'] = $title;
    $_SESSION['description'] = $description;
    $_SESSION['due_date'] = $due_date;
    $_SESSION['status'] = $status;

    $valid = true;

    if (empty($title)) {
        $_SESSION['titleErr'] = "Title must be filled out.";
        $valid = false;
    }

    if (empty($due_date)) {
        $_SESSION['due_dateErr'] = "Due date must be selected";
        $valid = false;
    }

    if (!$valid) {
        header("Location:add.php");
        exit();
    }

    if ($valid) {
        $query = "INSERT INTO list(uid,title,description,due_date,status)
              VALUES('$uid','$title','$description','$due_date','$status')";

    $result = mysqli_query($conn, $query);

    unset($_SESSION['title']);
    unset($_SESSION['description']);
    unset($_SESSION['due_date']);
    unset($_SESSION['status']);
    }

    if ($result) {
        header("Location:home.php");
        exit();
    }
}
?>