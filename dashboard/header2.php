<?php
require_once('validate.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>about us</title>
    <!-- CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <!-- Bootstrap Font Icon CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <!--My Css -->
    <link rel="stylesheet" href="CSS/mystyle.css">
    <style>span{
        color: #fff;
    }
    nav {
	padding: 10px;
	text-align: center;
	font-size: 18px;
	background-color: #4be911;
}
input[type="text"],
input[type="number"],
input[type="datetime-local"],
input[type="date"],
select {
    width: 100%;
    padding: 10px;
    margin: 5px 0 20px;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}
.input{
 
}
.button-container {
    display: flex;
    justify-content: flex-end; /* Aligns buttons to the right */
    gap: 10px; /* Adds space between buttons */
    align :move right;
}
    </style>
</head>

<body>
    <div class="containar">
        <header id="header">
        <?php
        if($_SESSION['adminName']){
            $name = $_SESSION['adminName'];
            echo " <span class='fs-4'>wlcame: $name</span>";
        }

        
        ?>   
      
    

            <div class="col-md-3 text-end">
            <div  class="button-container">
            
           <a href='sign_out.php' class='btn btn-outline-danger btn-rounded '  >Sign Out<i class='fas fa-trash'></i></a>
            <a href='prof.php' class='btn btn-outline-info btn-rounded'>profile<i class='fas fa-trash'></i></a>
            
            </div>
            </div>
        </header>