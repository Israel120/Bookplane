<?php


include "config.php";
if (isset($_SESSION['update'])) {
    header("location: dashboard.php");
} else {
    exit('access deniel');
}

$id = $_GET['id'];

$sql =  "SELECT * FROM customer WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);








?>
<?php echo $id ?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit profile</title>
</head>

<body>
    <form action="">
        <input type="text" name="name" value="<?php echo $user['name']; ?>">
        <input type="text" name="username" value="<?php echo $user['username']; ?>">
        <input type="text" name="email" value="<?php echo $user['email']; ?>">

        <button type="submit" name="update">Update Profile</button>


    </form>

</body>

</html>