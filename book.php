<!DOCTYPE html>
<html lang="en" id="Booking">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/style.css">
    <title>Booking Trip</title>
</head>
<body onload="document.Register.ok.disabled = true;" >
  <header>
     <a href="index.php"> <button id="back">Back</button></a>
    </header>
      <fieldset>
          <div>
              <form name="Register" id="reg" action="#" method="post">
                 <legend><h1>Booking</h1></legend>
                <!--   <label>trip</label>
                  <input type="number" id="trip" name="trip">-->
                  
                  <label>Passport</label><br>
                  <input type="number" id="pass" name="passport" placeholder="Please insert the passport here" maxlength="10"><br>

                  <label>Country</label><br>
                  <select name="Country">
                    <optgroup label="Country">
                      <option value="1">Saudi Arabia</option>
                      <option value="2">Syria</option>
                      <option value="3">Palestine</option>
                      <option value="4">Egypt</option>
                      <option value="5">Paris</option>
                      <option value="6">London</option>
                      <option value="7">Italy</option>
                    </optgroup>
                  </select><br>

                  <label for="goingTime">Time for Going</label><br>
                  <input type="datetime-local" id="goingTime" name="go"><br>

                  <label class="form-check-label"> Sure:</label> 
                  <input class="form-check-input" type="checkbox" name="agree" id="sure" onclick="theChecker();">

                  <br><br>
                  <input type="submit" id="sub" name="ok" value="Booking">
                  <input type="reset" value="Reset" name="reset" id="res">
              </form>
              <?php
              if(isset($_POST['ok'])){
                require_once('config.php');
            $passport=$_POST['passport'];
            $country=$_POST['Country'];
            $time=$_POST['go'];
                $sql="insert into trip (p_passport,C_id,T_time) VALUES
                ('$passport',' $country',' $time')";
                $exe=mysqli_query($conn,$sql);
        if(!$exe){
          die("Insert Error");
            }
            header('Location: index.php');
           
     mysqli_close($conn);
            }
          
                ?>
            </div>
      </fieldset>
  


  <script src="JS/scrpt.js"></script> 
</body>
</html>
