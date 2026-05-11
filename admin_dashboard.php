<?php

session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("location: login.php");
    exit();
}
include 'config.php';
$sql = "SELECT * FROM customer";
$result = mysqli_query($conn, $sql);


//Code to add user
if (isset($_POST['addUser'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO customer(
    name, username, email, password)
    VALUES ('$name', '$username', '$email', '$password')";
    $result = mysqli_query($conn, $sql);
    header("location: admin_dashboard.php");
    exit();
}




?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin_dashboard</title>
    <style>
        body {
            transition: all 3s;
            background: url(Images/Jet2.jpg);
            background-repeat: no-repeat;
            background-size: cover;
            background-position-x: center;
            padding-top: 5px;

        }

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

        /* Block  */

        .block_heading {
            text-align: center;
            color: tomato;
            font-size: 2rem;

        }

        .block {
            display: block;
            justify-self: center;

        }

        .logoutBtn {
            display: flex;
            font-size: 1.8rem;
            justify-content: end;
            margin: 0;
            padding: 0;


        }
    </style>

</head>

<body>
    <h3>Welcome <?php
                echo     $_SESSION['username'] ?>
    </h3>
    <div class="logoutBtn"><a href="logout.php">logout</a></div>


    <section class="block">
        <h2 class="block_heading">All Users</h2>
        <table border="3" style="background: rgb(0,0,70,0.7); color: black; font-size:1.5rem">
            <tr>
                <th>ID</th>
                <th>NAMe</th>
                <th>USERNAME</th>
                <th>EMAIL</th>
                <th>PASSWORD</th>
                <th>DELETE</th>
                <th>EDIT</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                   

                    <td> <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                    </td>
                </tr>
            <?php  }  ?>
        </table>
    </section>



    <form method="POST" action="">
        <div class="form__content">
            <h2>Add users</h2>
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="addUser">Add user</button>

        </div>
    </form>

</body>

</html>