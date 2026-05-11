<?php


include 'config.php'; //Adding Database to this page so it can load the database directly from here
$message = ""; // variale that hold the message that will be display when the registration is sucuesful
$color = ""; // variable that hold the color 
//ISSET function check if the variavle which is sign up exist


if (isset($_POST['signup'])) {

    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];
    $filename = $_FILES['profile_image']['name'];
    $tmpname = $_FILES['profile_image']['tmp_name'];
     $filetype = pathinfo($filename, PATHINFO_EXTENSION);
   
   
    if($filetype != "jpg" && $filetype != "png" && $filetype != "webp"){
        die("filetype must be jpg, png,webp");
    }
    $filename = uniqid() ."-" . $_FILES['profile_image']['name'];
    move_uploaded_file($tmpname, "uploads/" . $filename);
    $user_check = "SELECT * FROM Customer  WHERE username = '$username' OR email = '$email'";
    $result = mysqli_query($conn, $user_check);
    if (mysqli_num_rows($result) > 0) {
        $users = mysqli_fetch_assoc($result);
        if ($users['username'] == $username) {
            $message = "username already exist";
            $color = "red";
        } elseif ($users['email'] == $email) {
            $message = "Email already exist";
            $color = "darkred";
        }
    } else {
        $sql = "INSERT INTO Customer (name, username, password, email, image) 
    VALUES ('$name', '$username', '$password', '$email', '$filename')";


        //Checking if the Database  if the user information colledcted is connected to the database 
        if (mysqli_query($conn, $sql)) {
            $message = "Registration sucessful";
            $color = "green";
        } else {
            $message = "Registration failed";
            $color = "red";
        }
    }
    mysqli_close($conn); //Closing the connection from the Database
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
            margin: 0;
            height: 100vh;
        }

        /* Input  */
        input {
            display: block;
            margin: 2rem auto;
            border-radius: 5px;
        }

        button {
            display: block;
            justify-self: center;
            border-radius: 20px;
            padding: 0.40rem 2rem;
            background: #393939;
            color: #ffff;
        }

        p {
            display: block;
            justify-self: center;
        }

        .form__content {
            display: block;
            justify-self: center;
            background: rgb(0, 10, 60, 0.8);
            color: #ffffff;
            width: 250px;
            padding: 2rem;
            margin-top: 2rem;
        }

        a {
            justify-self: center;
            padding-left: 0.40rem;
            text-decoration: none;
            color: tomato;


        }

        .form__content h2 {
            display: flex;
            justify-content: center;
        }

        @media screen and (min-width:768px) {

            .form__content {
                width: 400px;
            }

        }



        /* Navigaion  */

        .navigation {
            background: rgb(0, 0, 0, 0.4);
            margin: 0.2rem auto;

        }

        .navigation__list {
            display: block;
            justify-content: space-between;
            list-style: none;
            padding: 0;



        }

        li a {
            display: block;
            text-decoration: none;
            padding: 0.4rem;
            color: tomato;
            font-size: 1.2rem;
            margin: 0;

        }

        li a:hover {
            color: gold;

        }

        .logo {
            display: block;
            justify-self: center;
            align-items: center;
            padding: 0.4rem;
            font-size: 2rem;
            color: tomato;
            flex-wrap: wrap;
        }

        .image {
            padding-left: 2.5rem;
        }

        @media screen and (min-width:768px) {

            .navigation {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: nowrap;
                background: rgb(0, 0, 0, 0.8);




            }

            .navigation__list {
                display: flex;
                justify-content: space-between;
                white-space: nowrap;
                gap: 2rem;

            }

            .logo {
                display: flex;
                align-content: center;
                align-items: center;


            }
        }
    </style>
</head>

<body>

    <section>

        <nav class="navigation">
            <div class="logo">BookPlanE</div>
            <ul class="navigation__list">
                <li><a href="Index.php">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Info</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="#">Whatsapp</a></li>
            </ul>

        </nav>
    </section>

    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form__content">

            <p style="color: <?php echo $color; ?>;">
                <?php echo $message; ?>
            </p>
            <h2>Register</h2>
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="file" name="profile_image" class="image">
            <button type="submit" name="signup">Sign up</button>

            <p>Already have an account?<a href="login.php">login</a></p>
        </div>
    </form>

</body>

</html>