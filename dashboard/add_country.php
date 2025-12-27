<?php
require_once("header2.php");
require_once('nav.php');
?>
<?php
 
 if(isset($_POST['added'])){
   require_once('../config.php');
   $countryName = $_POST['countryName'];
   $countryPrice = $_POST['price'];
   $sql= "insert into country (C_name,C_price)
   VALUES ('$countryName','$countryPrice ')" ;
   $result=mysqli_query($conn,$sql);
   if(!$result){
     die(mysqli_error($conn));
       }
       else{
           header('location:country.php');
       }
mysqli_close($conn);

 }
?>
<hr>
    <form name="User" id="edit_user" action="" method="POST" enctype="multipart/form-data">
            <table class="table">
                <tr>
                    <td><label for="passwordInput1">name of country:</label></td>
                    <td><input class="form-control" id="pass" type="text" name="countryName"
                            placeholder=""></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                <td><label for="passwordInput1">price:</label></td>
                    <td><input class="form-control" id="pass" type="number" name="price"
                            placeholder=""></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                <td>
                
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
             
                                    <td>
                                        <input class="btn btn-success" type="submit" value="edit" name="added">
                                        <a href="./country.php" class="btn btn-danger">Cancel</a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </form>