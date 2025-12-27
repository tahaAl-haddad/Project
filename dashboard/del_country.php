<?php
$countryNo = $_GET['dl'];
require_once('../config.php');
$sql = "delete from country where C_id ='$countryNo'";
$result = mysqli_query($conn,$sql);
if(!$result) {
    die ("Error delete".mysqli_error($conn));
}
header('location:country.php');
mysqli_close($conn);
?> 