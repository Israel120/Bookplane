<?php
session_start();
include 'config.php';

$message = "";
if (isset($_GET['message'])) {
    $message =htmlspecialchars($_GET['message']);
     $color = "green";
}
if (isset($_POST['signin'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
   
    
    

    $sql = "SELECT * FROM Customer WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);


    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['username'] = $row['username'];
            $_SESSION['name'] = $row['name'];
        
            $_SESSION['image'] = $row['image'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role'];
            
            if ($row['role'] == 'admin') {
                header("location: admin_dashboard.php");
            } else {
                header("location: dashboard.php");
            }
            exit();
        } else {
            $message = "Wrong password";
            $color = "red";
        }
    } else {
        $message = "User not found";
        $color  ="darkred";
        
    }
}

?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

 <style>
        body {
            transition: all 3s;
            background: url(Images/PlaneSmall.jpg);
            background-repeat: no-repeat;
            background-size: cover;
            background-position-x: center;
            padding-top: 5px;
            margin: 0;


        }

        form {
            background: rgb(0, 10, 60, 0.8);
            margin: 2rem auto;
            padding: 2rem 2rem;
            width: 300px;

        }

        input,
        button {
            display: block;
            justify-self: center;
            margin: 2rem;
            border-radius: 20px;
            outline: none;
            border: 0;
            padding: 0.50rem 1rem;
            text-align: center;
            color: #393939;

        }

        button {
            padding: 0.50rem 2rem;
            background: #393939;
            color: #ffff;
            margin: 0;
            display: flex;
            flex-shrink: 0;
        
        }

        .login__content {
            padding: 2rem 2rem;
        }

        form,
        p {
            display: block;
            justify-self: center;
            color: #ffffff;


        }

        form,
        a {
            text-decoration: none;
            color: #393939;
            padding-left: 1rem;
            font-size: 1.2rem;
        }

        form .inputBtn{
            display: flex;
            justify-content: center;
            padding-left: 2rem;

        }
        form .PasswordBtn{
                color: red;
                font-size: 1;
                display: flex;
                flex-shrink: 0;
        }
        

        form h2 {
            justify-self: center;
            color: #ffffff;
        }

        section h2 {
            display: flex;
            justify-content: center;
        }
        
        .registerBtn{
            color: tomato;
            
        }
       
        @media screen and (min-width:768px) {
            form {
                width: 400px;
            }

        }

        /* navigation  */
        .nav_container {
            align-content: center;
            align-items: center;
            background: rgb(0, 0, 0, 0.4);
            display: flex;
            flex-direction: column;
            flex-wrap: wrap;
            font-size: 1.3rem;
            justify-content: center;
            padding: 0.4rem;
            margin: 0;

        }

        .nav_container h2 {
            display: flex;
            justify-content: center;
            align-content: center;
            padding-left: 3rem;
            margin: 0;
            color: tomato;
            flex-shrink: 0;
            



        }

        .nav_container h2:hover {
            color: yellowgreen;
        }

        .navigation_list,
        li {
            display: block;
            padding-left: 1rem;
            margin: 1rem;
            flex-wrap: wrap;
            flex-shrink: 0 ;


        }

        li a {
            color: tomato;
            text-decoration: none;
            font-size: 1.5rem;

        }

        li a:hover {
            color: yellow;
        }

        /* Footer  */
        footer {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100dvh;

        }

        .footer_content {
            background: #393930;
            width: 100%;
            text-align: center;
            align-self: flex-end;
            font-size: 1.3rem;
        }



        @media screen and (min-width:768px) {
            .nav_container {
                display: flex;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                padding: 1.3rem;
                flex-wrap: nowrap;
                padding: 0;
                
            }

            .navigation_list,
            li {
                display: flex;
                flex-shrink: 0;
                flex-wrap: nowrap;
            }

            li a {
                font-size: 1.5rem;
            }

            h2 {
                padding-left: 0;

            }

            li a:hover {
                color: yellowgreen;
            }
        }
 </style>
</head>

<body>

    <section class="nav_container">
        <h2>BookPlanE</h2>
        <nav>
            <ul class="navigation_list">
                <li><a href="">Contact</a></li>
                <li><a href="">Home</a></li>
                <li><a href="">Book now</a></li>
                <li><a href="Index.php">Back</a></li>
            </ul>
        </nav>

    </section>
    <section>
        <h2>Welcome to login </h2>
    </section>

    <form action="" method="POST">
        <div class="login__content">

            <?php if (!empty($message)) { ?>
                <p style="color: <?php echo  $color; ?>">
                    <?php echo $message; ?></p>

            <?php } ?>
            <h2>Login</h2>
            <input type="text" name="username" placeholder="Enter user name">
            <input type="password" name="password" placeholder="Enter password">
            <div class="inputBtn Reset">
                <button type="submit" name="signin">Sign in</button>
                <a href="password.php" class="PasswordBtn">Forget password</a>
            </div>
        </div>
        <p>Not a user?<a href="register.php" class="registerBtn">Register</a></p>
    </form>

    <?php
    ?>










    <footer>
        <div class="footer_content">
            <p>&copy;2026 BookPlane.ng</p>
        </div>
    </footer>




</body>

</html>