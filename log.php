
<?php

session_start();


?>

<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/sign.css">
<style>
    input[type="submit"]{
    width: 50%;
    background-color: #4CAF50;
    color: white;
    padding: 14px 20px;
    margin: 8px 0;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
input[type="text"]
{
    width: 50%;
    padding: 10px;
    margin: 5px 0 20px;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}



</style>
    <title>log in</title>
   
</head>

<body>
<?php
//$E_email = "";
//$E_password = "";
$er = "";
//$OK = 1;
if(isset($_POST['login'])){
  
      require_once('config.php');
      $email = ($_POST['useremail']);
      $pass = md5($_POST['userpass']);
      $sql = "select * from passenger where p_email = '$email' and p_passworld = '$pass'";
      $exe = mysqli_query($conn,$sql);
      while($row = mysqli_fetch_assoc($exe))
      {
        if($email == $row['p_email'] && $pass == $row['p_passworld'])
        {
          $_SESSION['Name'] = $row ['p_name'];
          $_SESSION['Email'] = $row ['p_email'];
          header('location:index.php');
        }
      }
      if(!$email == $row['p_email'] && !$pass == $row['p_passworld'])
      {
        $er = 'Error in Email or Password'.mysqli_connect_error();
      }
    }
  

?>
    <div class="container">
        <div class="row">
            <header>
                <fieldset>
                <a href="index.php"> <button id="back">Back</button></a>
                <h1>log in</h1>
            </header>
            
            <div class="col-4"></div>
            <div class="col-md-8">
            <form action = "login.php" method="POST">   
                        <tr>
                            <td><label>Email:</label></td>
                            <td><input class="form-control , box" id="email" type="email" name="useremail"></td>
                            <td>
                            </td>
                        </tr>
                        <tr>
                            <td><label >Password:</label></td>
                            <td><input class="form-control , box" id="pass" type="password" name="userpass"></td>
                            <td>
                                
                            </td>
                        </tr>
                        
                            <td>
                           
                                <button class="btn btn-primary , input"  type="submit" value="log in" name="login">log in</button>
                                <p style="background-color: red ;"><?php echo $er; ?></p>
                            </td>
                        </tr>
                    </table>
                </fieldset>
                </form>
  
      
            </div>
            <footer>
                <p> &copy جميع الحقوق محفوظة 2024</p>
                
            </footer>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa"
        crossorigin="anonymous"></script>
            <script src ="JS/sign.js"></script>
        </div>
    </div>
    <!-- JavaScript Bundle with Popper Bootstrap -->
    
    
</body>

</html>
