<?php
session_start();
include "config.php";

$message = "";
$color = "";
if (isset($_POST['submitBtn'])) {
    $email = $_POST['email'];

    $sql = "SELECT * FROM customer WHERE email = '$email'";
    $mysqlResult = mysqli_query($conn, $sql);

    if (mysqli_num_rows($mysqlResult) > 0) {
        $_SESSION['resetEmail'] = $email;
        header("location: resetPassword.php");
        exit();
    } else {
        $message = "email not found";
        $color = "red";
    }
}



?>











<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>password</title>
    <style>
        body {
            background-image: url(Images/PlaneSmall.jpg);
            background-position-x: center;
            background-size: cover;
            height: 100vh;
            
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
        }

        .form_content {
            display: block;
            justify-self: center;
            font-size: 2rem;
            text-align: center;
        }

        form p {
            text-align: center;
            text-transform: capitalize;
        }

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
    <div class="form_content">
        <h3 class="PaswordTitle">Password Reset</h3>
        <p>Reset your password by entering your registered email</p>
    </div>
    <div class="form_container">

        <form action="" method="POST">
            <p style="color:red"><?php echo $message; ?></p>
            <div class="input_content">
                <input type="email" name="email" placeholder="email">
                <button type="submit" name="submitBtn">Submit</button>
            </div>
        </form>
    </div>

    <footer><?php include 'footer.php' ?></footer>

</body>

</html>