<?php
require('app/utils/connection.php');

$id=$_GET['id'];
$query = mysqli_query($con, "delete from Worker where Worker_id='$id'");
header('location:app/user/worker.php');
?>