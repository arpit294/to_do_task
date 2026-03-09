<?php
session_start();

//user ka login ka session exist karega tohi vo home page access kar sakta he or logout ke bina login/reg page access nahi kar sakta
if (isset($_SESSION['u_id'])) {
    header("Location: home.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(180deg, #020617, #0f172a);
        }

        .container-box {
            width: 350px;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            background: #0B1A2B;
        }

        #background {
            position: fixed;
            width: 100%;
            height: 100vh;
            z-index: -1;
        }

        label {
            color: white;

        }

        h2 {
            color: #3b82f6;
            ;
        }

        

        p {
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

       
    </style>

</head>

<body>
    <div id="background"></div>
    <div class="container-box">

        <form action="loginvali.php" method="post" id="myform">
            <h2 class="text-center mb-4">Login</h2>
            <p>Login to access your dashboard</p>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email"  value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : "";  unset($_SESSION['email']); ?>">
                <span class="text-danger emailErr">
                    <?php echo isset($_SESSION['emailErr']) ? $_SESSION['emailErr'] : ""; unset($_SESSION['emailErr']); ?>
                </span>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password">
                <span class="text-danger passwordErr">
                    <?php echo isset($_SESSION['passwordErr']) ? $_SESSION['passwordErr'] : ""; unset($_SESSION['passwordErr']); ?>
                </span>
            </div>

            <button type="submit" class="btn btn-primary w-100" name="submit">Login</button>

            <div class="text-center mt-3">
                <p>you don't have an account?
                    <a href="register.php">Register</a>
                </p>
            </div>

            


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
        const emailErr = document.querySelector(".emailErr");
        const passwordErr = document.querySelector(".passwordErr");

        document.getElementById("myform").addEventListener("submit", function(e) {

            let valid = true;

            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;


            if (email === "") {
                emailErr.innerHTML = "Enter email";
                valid = false;
            } else if (!email.includes("@") || !email.includes(".")) {
                emailErr.innerHTML = "Invalid email";
                valid = false;
            } else {
                emailErr.innerHTML = "";
            }

            if (password === "") {
                passwordErr.innerHTML = "Enter password";
                valid = false;
            } else if (password.length < 6) {
                passwordErr.innerHTML = "Minimum 6 characters required";
                valid = false;
            } else {
                passwordErr.innerHTML = "";
            }

            if (!valid) {
                e.preventDefault();
            }

        });
    </script> 
</body>

</html>