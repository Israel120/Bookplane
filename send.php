<?php
session_start();
include "config.php";


if (isset($_POST['submit'])) {

    $message = "";
    $color = "";


    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];

    $file = $_FILES['myFile']['name'];
    $tmpname = $_FILES['myFile']['tmp_name'];
   

    $filetype = pathinfo($file, PATHINFO_EXTENSION);
    if ($filetype != "jpg" && $filetype != "png" && $filetype != "webp") {
        die("filetype must be jpg, png, webp");
    }
   


else{
    

 $filename = uniqid() . "_" . $_FILES['myFile']['name'];
    move_uploaded_file($tmpname, "uploadss/" . $file);
    
$sql = "INSERT INTO mymember  (name, lastname, email, image)
VALUES  ('$name', '$lastname', '$email', '$file')";

$result = mysqli_query($conn, $sql);
if (!$result) {
    $message = "registration not succsseful". mysqli_error($conn);
} else {
    $message = "registration successful";
}

}

mysqli_close($conn);

}





?>













<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload your document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        .form__content {
            display: block;
            justify-self: center;
            background: rgb(0, 10, 60, 0.8);
            color: #ffffff;
            width: 250px;
            padding: 2rem;
            margin-top: 1rem;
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

        input {
            margin: 0.4rem;
        }

        button {
            display: block;
            margin-left: 1rem;

        }

        @media screen and (min-width:768px) {

            .form__content {
                width: 400px;
            }

        }
    </style>
</head>

<body>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form__content mb-3">
            <input type="text" name="name" class="form-control form-control-lg" placeholder="name">
            <input type="text" name="lastname" class="form-control form-control-lg" placeholder="lastname">
            <input type="email" name="email" class="form-control form-control-lg" placeholder="email">
            <input type="file" name="myFile">
            <button type="submit" name="submit" class="btn btn-primary mb-3">Submit</button>
        </div>
    </form>

</body>

</html>