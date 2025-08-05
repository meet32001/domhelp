<?php
require('app/utils/connection.php');

if (!isset($_SESSION['admin'])) {
    header('location:app/auth/login.php');
}

$id = $_GET['id'];
$query = mysqli_query($con, "DELETE FROM services WHERE Service_id='$id'");
header('location:app/admin/manage-category.php');
?>