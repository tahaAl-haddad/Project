<?php
$server = "localhost";
$username = "root";
$password = "";
$db_name = "ariline_db"; 

$conn = @mysqli_connect($server,$username,$password,$db_name); 
if (!$conn){
    die("Connect Error".mysqli_connect_error());
}
?>