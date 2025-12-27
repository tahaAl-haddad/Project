<?php
$passport = $_GET['dl'];
require_once('../config.php');
$sql = "delete from passenger where p_passport='$passport'";
$result = mysqli_query($conn,$sql);
if(!$result) {
    die ("Error delete".mysqli_error($conn));
}
header('location:index.php');
mysqli_close($conn);
?> 