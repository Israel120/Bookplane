<?php

session_start();
include "config.php";

if (!isset($_SESSION['resetEmail'])) {
    header("location: password.php");
    exit();
}

$message = "";

if (isset($_POST['resetBtn'])) {
    $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_SESSION['resetEmail'];
    $sql = "UPDATE customer SET password = '$newPassword' WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        unset($_SESSION['resetEmail']);
        $message = "password updated sucessful";
    } else {
        $message = "Error updating password";
    }
}




?>

<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>

         body{
            background-image: url(Images/PlaneSmall.jpg);
            background-position-x: center;
            background-size: cover;
        }
        .form_container {
            display: flex;
            justify-self: center;
            margin: 0;
           

        }

        form {
            border-radius: 10px;
            background: rgb(1, 30, 100, 0.6);
            padding: 2rem;
            width: 200px;
        }

        form input {
            display: block;
            margin: 1rem auto;
            padding: 0.4rem;
            text-align: center;
        }

        form button {
            background: cyan;
            color: #fff;
            width: 170px;
            padding: 0.3rem;
            border-radius: 20px;
            display: block;
            justify-self: center;
        }

        .PaswordTitle {
            color: tomato;
            font-size: 2rem;
            display: block;
            text-align: center;
        }

        .form_content {
            display: block;
            justify-self: center;
            font-size: 2rem;
            text-align: center;
        }
        form p{
            text-align: center;
            text-transform: capitalize;
        }

        form a{
            display: block;
            color: #fff;
            font-size: 1.5rem;

        }

        /* footer  */
        footer{
            display: flex;
            justify-self: center;
            width: 100%;
            position: fixed;
            bottom: 0;
        }
    </style>
</head>

<body>
    <h2 class="PaswordTitle">Reset Password</h2>
    <div class="form_container">


        <form action="" method="POST">
            <p style="color:green">
                <?php echo ($result) ? 'green' : 'red'; ?>
                <?php  echo $message ;?>
            </p>
            <div class="form_content">
                <input type="password" name="password" placeholder="New password" required>
                <button type="submit" name="resetBtn">Reset Password</button>
                <a href="login.php">Login</a>
            </div>
        </form>
    </div>

    <footer><?php  include 'footer.php'; ?></footer>

</body>

</html>