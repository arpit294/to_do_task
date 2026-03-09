<?php
session_start();
include "dbconnection.php"; // database connection file


//checking session for login user
if (!isset($_SESSION['u_id'])) {
    header("Location: login.php");
    exit();
}


$uid = $_SESSION['u_id'];
$query = "SELECT * FROM list WHERE uid='$uid'";
$result = mysqli_query($conn, $query);

?>


<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #020617;
            color: white;
            font-family: Arial;
        }

        .container-box {
            max-width: 1000px;
            width: 95%;
            margin: auto;
            margin-top: 60px;
            background: #0B1A2B;
            padding: 30px;
            border-radius: 10px;
        }

        table {
            color: white;
        }

        .logout {
            float: right;
        }

        #background {
            position: fixed;
            width: 100%;
            height: 100vh;
            z-index: -1;
        }

        h2 {
            color: #3b82f6;
        }
    </style>

</head>

<body>

    <div id="background"></div>

    <div class="container-box">

        <h2>My Todo List</h2>

       
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <a href="add.php" class="btn btn-primary mb-2">Add Task</a>
            <a href="logout.php" class="btn btn-danger mb-2">Logout</a>
        </div>


        <div class="table-responsive">
            <table class="table table-dark table-bordered">

                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Action</th>

                </tr>


                <?php

                if (mysqli_num_rows($result) > 0) {

                    while ($row = mysqli_fetch_assoc($result)) {

                ?>

                        <tr>

                            <td><?php echo $row['id']; ?></td>

                            <td><?php echo $row['title']; ?></td>

                            <td><?php echo $row['Description']; ?></td>

                            <td><?php echo $row['due_date']; ?></td>

                            <td>
                                <?php
                                if ($row['status'] == "pending") {
                                    echo "<span class='badge bg-danger'>Pending</span>";
                                } else {
                                    echo "<span class='badge bg-success'>Completed</span>";
                                }
                                ?>
                            </td>
                            <td>
                                <?php echo $row['created']; ?>
                            </td>

                            <td>

                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>

                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Delete</a>

                            </td>

                        </tr>

                    <?php
                    }
                } else {
                    ?>

                    <tr>
                        <td colspan="7" class="text-center">No tasks found</td>
                    </tr>

                <?php
                }
                ?>

            </table>

        </div>




</body>

</html>


<!-- 
 background -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r121/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.net.min.js"></script>

<script>
    VANTA.NET({
        el: "#background",
        mouseControls: true,
        touchControls: true,
        backgroundColor: 0x0f172a,
        color: 0x3b82f6,
        points: 10,
        maxDistance: 20
    })
</script>