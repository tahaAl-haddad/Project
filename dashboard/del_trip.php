<?php
$trip = $_GET['dl'];
require_once('../config.php');
$sql = "delete from trip where T_id ='$trip'";
$result = mysqli_query($conn,$sql);
if(!$result) {
    die ("Error delete".mysqli_error($conn));
}
header('location:trip.php');
mysqli_close($conn);
?> 