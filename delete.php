<?php 

session_start();
if(isset($_SESSION['user'])  || $_SESSION['role'] !== 'admin'){
    echo "Access denied";
    exit();
}

include 'config.php';

$id = $_GET['id'];
$sql = "DELETE FROM customer WHERE id ='$id'";

if (mysqli_query($conn, $sql)){
    header("location: admin_dashboard.php");
    exit();
}
else{
    echo "Delete failed";
}

?>