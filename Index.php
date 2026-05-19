<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Book Your Plane NOW!</title>
    <link rel="stylesheet" href="CSS/style.css" />
    <style>
        :root {}

        /* Typograph */
        html {
            font-size: 62.5%;
        }

        *,
        *::before,
        *,
        *::after {
            box-sizing: border-box;
        }

        body {
            transition: all 3s;
            background-image: url(Images/PlaneSmall.jpg);
            background-repeat: no-repeat;
            background-size: cover;
            background-position-x: center;
            padding-top: 80px;
             margin: 0;
             position:relative;
    
              
               



        }

        section {

            padding-top: 10rem;

        }

        .navigation {

            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: rgb(0, 0, 0, 0.4);
            display: block;
            justify-self: center;



        }





        /* Navigaion  */

        .navigation__list {

            list-style: none;
            padding: 0;




        }

        li a {
            display: block;
            text-decoration: none;
            padding: 1rem;
            color: tomato;
            font-size: 2rem;


        }

        li a:hover {
            color: gold;

        }

        .logo {
            display: block;
            justify-self: center;
            align-items: center;
            padding-left: 2.5rem;
            font-size: 2rem;
            color: tomato;
            flex-wrap: wrap;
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

            body {
                background: url(Images/PlaneSmall.jpg);
                background-repeat: no-repeat;
                background-size: cover;
                background-position-x: center;
                max-height: 100dvh;
            }

            section {

                padding-top: 0;

            }

        }

        /* Inputgroup  */
        .inputgroup {
            display: block;
            padding: 1.2rem;

            justify-self: center;
            align-content: center;



        }

        .inputgroup input {

            border-radius: 20px;
            text-align: center;
            outline: 0;
            border: 0;
            padding: 1rem 0;
            margin-bottom: 1rem;





        }

        @media screen and (min-width:768px) {
            .inputgroup {
                display: flex;
                align-content: center;

            }

            .inputgroup input {
                display: flex;
                flex-shrink: 0;
                width: 100%;
                padding: 1rem 0.10rem;
                margin: 0;

            }


        }


        /* Button  */
        .btn {
            background-color: tomato;
            border-radius: 20px;
            padding: 0.30rem 2rem;
            color: #ffffff;
            text-decoration: none;
            outline: 0;
            border: 0;


        }

        .btn--primary {
            background: red;


        }

        .btn--primary:hover {
            background: grey;
        }

        .btn--secondary {
            background: tomato;

        }


        .btn--secondary:hover {
            background: grey;
        }

        .button {
            display: flex;
            justify-content: center;
            gap: 2rem;
        }



        /* Login */
        .form__container {


            padding: 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            width: 100%;
            font-size: 2rem;


        }

        .login__content {
            display: block;

            padding: 3rem 3rem;
            margin: 2rem 1rem;
            background: rgb(201, 187, 184);
            border-radius: 20px;



        }

        .login__content input {
            margin: 1rem 1rem;
            padding: 0.60rem;
            border-radius: 10px;
            width: 400px;
            border: 0;
            outline: 0;


        }

        .login__content ::placeholder {
            color: #666666;
            padding-right: 1rem;


        }


        /* Register */
        .login--button {
            display: flex;
            align-self: center;
            margin-left: 5rem;
            padding: 1rem;
        }

        .login--button button {
            padding: 0.80rem 4rem;
        }

        .login--button p {
            display: flex;
            font-size: 1rem;
        }



        /* Hero  */


        .hero {
            display: flex;
            flex-direction: column;
            justify-content: center;
            margin-top: 8rem;
           







        }

        .hero__content {
            text-align: ;

        }

        /* .hero h1 {
            color: tomato;
            font-size: 3rem;
            text-align: center;
        }

        .hero p {
            color: tomato;
            font-size: 3rem;
            text-align: center;

        } */

        @media screen and (min-width:768px) {

            .hero {
                display: block;
                justify-self: center;
                max-height: 100dvh;

            }

        }

        /* footer */
        footer {
            display: flex;
            justify-content: center;
            align-items: center;
            position: fixed;
            bottom: 0;
            width: 100%;



        }

        .footer_content {
            background: #393930;
            text-align: center;
            align-self: flex-end;
            font-size: 1.3rem;
        }
        
    </style>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>BookPlanE</title>

    </head>

<body>
    <header>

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
            <div class="inputgroup">
                <input type="text" placeholder="Search" />
            </div>
        </nav>
    </header>
    <section class="hero">
        <div class="hero__content">
            <h1>Fly Smarter with BookPlanE</h1>
            <p>
                Find the best flight deals, explore destinations, and book your trip
                in minutes.
            </p>
        </div>

        <div class="features">
            <div class="button">
                <a href="register.php" class="btn btn--primary">Book Now</a>
                <a href="#" class="btn btn--secondary">Explore Flights</a>
            </div>
        </div>
    </section>

    <footer>
        <footer_content>
            <p>&copy;2026 BookPlanE All Right Resevered</p>
        </footer_content>
    </footer>
</body>

</html>