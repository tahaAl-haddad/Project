<?php
require_once("header2.php");
require_once('nav.php');

?>
      <?php
              if(isset($_POST['added'])){
                require_once('../config.php');
            $passport=$_POST['passport'];
            $country=$_POST['Country'];
            $time=$_POST['go'];
                $sql="insert into trip (p_passport,C_id,T_time) VALUES
                ('$passport',' $country',' $time')";
                $exe=mysqli_query($conn,$sql);
        if(!$exe){
          die("Insert Error");
            }
            else{
                header('location:trip.php');
            }
     mysqli_close($conn);
          
    }
                ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2>Add Trip</h2>
    <hr>
    <form name="User" id="edit_user" action="" method="POST" enctype="multipart/form-data">
            <table class="table">
                
                 
                <tr>
                    <td><label for="passwordInput1">passport:</label></td>
                    <td><input class="form-control" id="pass" type="number" name="passport"
                            placeholder=""></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                 
                <label>Country</label><br>
                  <select name="Country">
                    <optgroup label="Country">
                      <option value="1">Saudi Arabia</option>
                      <option value="2">Syria</option>
                      <option value="3">Palestine</option>
                      <option value="4">Egypt</option>
                    </optgroup>
                  </select><br>
                    </td>
                </tr>
                <tr>
                   <td> 
                  <label for="goingTime">Time for Going</label><br>
                  <input type="datetime-local" id="goingTime" name="go"><br>

                    </td>
                </tr>
                   
                             
                                    <td>
                                        <input class="btn btn-success" type="submit" value="Add" name="added">
                                        <a href="./trip.php" class="btn btn-danger">Cancel</a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </form>
                  