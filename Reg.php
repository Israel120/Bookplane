<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "userdata";
//Connecting to Database
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die(mysqli_connect_error());
    echo "Connection failed";
} else {
    echo "";
}
//Getting user input from the HTML form and storing them in the above variables
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$email = $_POST['email'];

//Connecting the  user input to the table in the database, first name the colown name in the table if there is not create another colwmn so user data can be save in the table base
$sql =  "INSERT INTO  order_item (name, lastname, username, password, email)
        VALUES  ('$fname', '$lname', '$username', '$password' ,'$email')";
//Checking if the Database and user input is  sent to the database 
if (mysqli_query($conn, $sql)) {
    echo "Registration Sucessful";
} else {
    echo "Registration not Sucessful"  . mysqli_error($conn);
}

//closing the connection 
mysqli_close($conn);

