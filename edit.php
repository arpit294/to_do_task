<?php
session_start();
include "dbconnection.php";

if (!isset($_SESSION['u_id'])) {
    header("Location:login.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM list WHERE id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #e0f7fa, #f1f8ff);
        }

        .edit-box {
            width: 350px;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            background: #0B1A2B;
        }

        label,
        p {
            color: white;

        }

        h2 {
            color: #3b82f6;
        }

        #background {
            position: fixed;
            width: 100%;
            height: 100vh;
            z-index: -1;
        }
    </style>

</head>

<body>
    <div id="background"></div>
    <div class="edit-box">

        <form action="editvali.php?id=<?php echo $id; ?>" method="post" id="myform">

            <h2 class="text-center mb-4">Edit Task</h2>

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="title" id="title" placeholder="Enter your title" value="<?php echo $row['title']; ?>" ?>"
                    
                 <span class="titleErr"   style="color: red;"><?php echo isset($_SESSION['titleErr']) ? $_SESSION['titleErr'] : "";
                                            unset($_SESSION['titleErr']); ?></span>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="Description" id="description"
                    placeholder="Enter your description" rows="3"><?php echo $row['Description']; ?></textarea>
            </div>


            <div class="mb-3">
                <label class="form-label">Due Date</label>
                <input type="date" class="form-control" name="due_date" id="due_date" value="<?php echo $row['due_date'] ?>">
                <span class="due_dateErr" style="color: red;"><?php echo isset($_SESSION['due_dateErr']) ? $_SESSION['due_dateErr'] : "";
                                            unset($_SESSION['due_dateErr']); ?></span>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" id="status">
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100">
                Edit
            </button>

        </form>

    </div>

    <!-- background purppose -->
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

   
    <script>
    const titleErr = document.querySelector(".titleErr");
    const due_dateErr = document.querySelector(".due_dateErr");

    document.getElementById("myform").addEventListener("submit", function(e) {
        let valid = true;
        var title = document.getElementById("title").value;
        var dueDate = document.getElementById("due_date").value;

        if (title === "") {
            titleErr.innerHTML = "Title is required.";
            valid = false;
        } else {
            titleErr.innerHTML = "";
        }

        if (dueDate === "") {
            due_dateErr.innerHTML = "Due date is required.";
            valid = false;
        } else {
            due_dateErr.innerHTML = "";
        }

        if (!valid) {
            e.preventDefault();
        }

        if (valid) {
                alert("task Edited Successfull.")
            }

    });
</script>
</body>

</html>