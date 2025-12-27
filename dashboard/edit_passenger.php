<?php
require_once('header2.php');
 require_once('nav.php');
?>
 
       <?php
       if (isset($_GET['ed'])) {
           $passport = $_GET['ed'];
           require_once('../config.php');
       
           // استعلام لجلب البيانات
           $sql = "SELECT * FROM passenger WHERE p_passport = '$passport'";
           $result = mysqli_query($conn, $sql);
           
           if (!$result) {
               die("Select Error: " . mysqli_error($conn)); // عرض رسالة الخطأ
           }
       
           // تحقق مما إذا كانت هناك بيانات
           if ($row = mysqli_fetch_assoc($result)) {
               $name = $row['p_name'];
               $passport = $row['p_passport'];
               $email = $row['p_email'];
               $password = $row['p_passworld'];
               $phone = $row['p_phone'];
               $gender = $row['p_gender'];
               $country = $row['p_country'];
               $type = $row['p_type'];
               $img = $row['p_image'];

               if (isset($_POST['edit'])) {
                if (isset($_FILES['p_image']) && !empty($_FILES['p_image']['tmp_name'])) {
                   $folder = "../image/";
                    $img = $_FILES['p_image']['name'];
                    $tmp = $_FILES['user_uplode']['tmp_name'];
                   $name = $_POST['name'];
                   $email = $_POST['email'];
                   $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                   $phone = $_POST['phone'];
                   $gender = $_POST['gender'];
                   $country = $_POST['country'];
                   $type = $_POST['type'];
                
                   $sql = "UPDATE passenger SET 
                           p_name='$name', 
                           p_email='$email', 
                           p_passworld='$password', 
                           p_phone='$phone', 
                           p_gender='$gender', 
                           p_country='$country',
                           p_type = '$type',
                           p_image='$img'
                           WHERE p_passport='$passport'"; // تأكد من تحديد شرط WHERE
       
                   // تنفيذ الاستعلام
                   $exe = mysqli_query($conn, $sql);
                   
                   if (!$exe) {
                       die("Update Error: " . mysqli_error($conn)); // عرض رسالة الخطأ
                   } else {
                    move_uploaded_file($tmp, $folder . $img);//function in PHP is used to move an uploaded file from its temporary location to a permanent location on the server. Let's break down the function and its parameters
                       header('Location: index.php'); // إعادة التوجيه بعد النجاح
                       exit(); // إنهاء السكربت بعد إعادة التوجيه
                   }
               }
           } else {
               echo "No record found."; // رسالة في حال عدم وجود بيانات
           }
       }
       
       // إغلاق الاتصال بعد الانتهاء من جميع العمليات
       mysqli_close($conn);}
       ?>
       
<!-- main  -->
<div style="margin-top:20px;margin-bottom:20px;" class="row">
    <div class="col-md-2"></div>
    <div class="col-md-8">
        <h3>Edit</h3>
        
        <form name="User" id="edit_user" action="" method="POST" enctype="multipart/form-data">
            <table class="table">
                <tr>
                    <td><label class="form-label">Name:</label></td>
                    <td><input class="form-control" id="name" type="text" name="name"  value="  <?php echo $row['p_name']?>"></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                    <td><label for="passwordInput1">passport:</label></td>
                    <td><input class="form-control" id="pass" type="number" name="passport"  value="<?php echo $row['p_passport']?>"></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                    <td><label>Email:</label></td>
                    <td><input class="form-control" id="gm" type="email" name="email" value="<?php echo $row['p_email']?>" required oninput="checkPasswordMatch()"><br></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                    <td><label>password:</label></td>
                    <td><input class="form-control" id="paw" type="password" value="<?php echo $row['p_passworld']?>" name="password"></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>

                <tr>
                    <td><label>phone:</label></td>
                    <td><input class="form-control" id="ph" type="number"  value="<?php echo $row['p_phone']?>" name="phone"></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>

                <tr>
                    <td><label>Gender:</label></td>
                    <td>
                        <input class="form-check-input" id="gender"  value="<?PHP echo $row['p_gender']?>" type="radio" name="gender"
                            value="Male">Male <br>
                        <input class="form-check-input" id="gender"  value="<?PHP echo $row['p_gender']?>" type="radio" name="gender"
                            value="Female"> Female
                    </td>
                    <td>
                        <pre> *</pre>
                   
                    <td>
                        <div class="custom-select" name="user_country">
                            <div class="selected-item" name="user_country" onclick="toggleDropdown()">
                            <tr>
                            <td><label>Country:</label></td>
                            <td><select name="country" id="country" value="<?php echo $row['p_country'] ?>">
                                    <option>Chooes your country</option>
                                    <option value="Yemen">Yemen</option>
                                    <option value="China">China</option>
                                    <option value="KSA">KSA</option>
                                </select></td>
                                
                             
                                <br>
                                </td>
                    <tr>
                            <td><label>Type:</label></td>
                            <td><select name="type" id="t" value="<?php echo $row['p_type'] ?>">
                                    <option></option>
                                    <option value="User">User</option>
                                    <option value="Admin">Admin</option>
                                </select></td>
                                
                             
                                <br>
                </tr>
                <tr>
                <td>image of passport:</td>
                <td><?php  $imagePath = "../image/" . $img;
               if (file_exists($imagePath)) { // التحقق من وجود الصورة
                echo '<img src="' . $imagePath . '" alt="صورة الملف الشخصي" class="profile-image">';}?></td>
                <td><input class="form-control , input " type="file" id="fileInput" value="<?php echo $row['p_image'] ?>" name="p_image">
            <br>
        </td>
        </tr>   
       
                    <td><label class="form-check-label">Agree:</label> </td>
                    <td><input class="form-check-input" type="checkbox" name="agree" onclick="theChecker();">
                    </td>
                </tr>
                
                    <td></td>
                    <td>
                        <input class="btn btn-primary" type="submit" value="edit" name="edit">
                    </td>
                </tr>
            </table>
        </form>
    </main>
    
    