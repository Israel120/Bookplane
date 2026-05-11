<?php

session_start();
include 'config.php';

if ($_SESSION['role'] != 'admin') {
   
    exit("Acess denied");
}

if(!isset($_GET['id'])){
    exit("user id not exist");
}

$id = $_GET['id'];
$sql = "SELECT * FROM customer WHERE id = '$id' ";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
if(!$row){
    exit("User not found");
}

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];

    $updateUser = "UPDATE customer
    SET
    name = '$name',
    username ='$username',
    email = '$email'
    WHERE id = '$id'";
    $result = mysqli_query($conn, $updateUser);
    if($result){
        header("location: admin_dashboard.php");
        exit();
    }
    else{
       echo "update failed";
    }
}




?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>

<body>

    <form action="" method="POST">
        <input type="text" name="name" value="<?php echo $row['name']; ?>">
        <input type="text" name="username" value="<?php echo $row['username']; ?>">
        <input type="text" name="email" value="<?php echo $row['email']; ?>">

        <button type="submit" name="update">Update</button>


    </form>

</body>

</html>