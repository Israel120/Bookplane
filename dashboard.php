<?php

session_start();
include "config.php";










?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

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

        body {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        body {
            display: flex;
        }



        /* footer  */

        footer {
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            font-size: 2rem;
            color: #ffffff;
            justify-content: center;
            margin-top: auto;
            padding: 0;

        }

        header {
            display: block;
            text-align: center;

        }

        header h2 {
            margin: 0;
            padding: 0;

        }

        .image__container {
            display: flex;
            width: 100px;
            height: 100px;
            border-radius: 200px;
            object-fit: cover;
            background: red;
            margin-top: 0.5rem;
            justify-self: center;
        }

        .logoutBtn {
            display: flex;
            font-size: 1.8rem;
            text-decoration: none;
            justify-self: center;


        }

        .logoutBtn a {
            text-decoration: none;
            color: red;
        }




        @media screen and (min-width:768px) {



            header {
                display: flex;
                justify-content: space-between;

            }

            .image__container {
                display: flex;
                width: 100px;
                height: 100px;
                border-radius: 200px;
                object-fit: cover;
                background: red;
                margin-top: 0.5rem;
            }

            .logoutBtn {
                display: flex;
                font-size: 1.5rem;
                text-decoration: none;


            }

            .logoutBtn a {
                text-decoration: none;
                color: red;
            }

        }

        .block {
            border: 1px;
            border-radius: 2px;
            width: 100%;
            display: flex;
            background: rgb(20, 100, 150, 0.2);
        }

        .card__heading {
            display: flex;
            justify-self: center;
            align-items: center;
        }

        .card__content {
            display: block;
            justify-self: center;
        }
        .card__content a{
            text-decoration: none;
            color: red;
        }
    </style>

</head>

<body>
    <header>
        <h2>Welcome <?php echo  $_SESSION['username']; ?></h2>

        <div class="logoutBtn">
            <p><a href="logout.php">Log out</a></p>
        </div>
    </header>

    <div class="block">
        <div class="card__heading">
            <img src="uploads/<?php echo $_SESSION['image']; ?>" class="image__container">

        </div>

        <div class="card__content">
            <h2><?php echo $_SESSION['username'] ?></h2>
            <h2><?php echo $_SESSION['email']; ?></h2>
            <a href="editprofile.php">Edit Profile</a>
        </div>

    </div>
    <section>
        <h2>Book a flight</h2>
    </section>
    <section class="bookingForm">
    <h2>Book a Flight</h2>

    <form action="bookflight.php" method="POST">

        <input type="text" name="from" placeholder="From" required>

        <input type="text" name="to" placeholder="To" required>

        <input type="date" name="departure" required>

        <input type="date" name="return">

        <input type="number" name="passengers" placeholder="Passengers">

        <button type="submit">Book Flight</button>

    </form>
</section>

<section>
    <h2>My Bookings</h2>

    <table border="1">
        <tr>
            <th>From</th>
            <th>To</th>
            <th>Date</th>
            <th>Status</th>
        </tr>

        <tr>
            <td>Abuja</td>
            <td>Lagos</td>
            <td>2026-08-10</td>
            <td>Confirmed</td>
        </tr>
    </table>
</section>


    <!-- <section>
        <form action="" method="POST" enctype="multipart/form-data">
        <p>Uploard your profile</p>
        <input type="file">
        <input type="submit" value="submit" name="uploadprofile">
        </form>
    </section> -->


    <footer>
        <div class="footer__content">
            <p>&copy;2026 BookPlanE</p>
        </div>
    </footer>


</body>

</html>