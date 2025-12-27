<!DOCTYPE html>
<html lang="ar" id="sign">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <<link rel="stylesheet" href="css/sign.css">

    <title>Sign in</title>
   
</head>

<body onload="document.Register.ok.disabled = true;">
   <button id="Back">Back</button>
   
    <div class="container">
        <div class="row">
            <header>
                <fieldset>
                <h1>Sign in</h1>
            </header>
            <div class="col-4"></div>
            <div class="col-md-8">
                <form name="Register" id="reg"  method="post"  enctype="multipart/form-data">
                    <table>
                        <tr>
                            <td><label class="form-label">Name:</label></label></td>
                            <td><input class="form-control , box" id="name" type="text" name="user_name"
                                    placeholder=" Full Name"></td>
                            <td>
                                <pre> *</pre>
                            </td>
                        </tr>
                        <tr>
                            <td><label>passport number</label></td>
                            <td><input class="form-control , box" type="number" id="passNo" name="user_passport"></td>
                            <td>
                                <pre> *</pre>
                            </td>
                        </tr>
                        <tr>
                            <td><label>Email:</label></td>
                            <td><input class="form-control , box" id="email" type="email" name="user_email"></td>
                            <td>
                                <pre> *</pre>
                            </td>
                        </tr>
                        <tr>
                            <td><label >Password:</label></td>
                            <td><input class="form-control , box" id="pass" type="password" name="user_password1"></td>
                            <td>
                                <pre> *</pre>
                            </td>
                        </tr>
                        <tr>
                            <td><label>Confirm Password</label></td>
                            <td><input class="form-control , box" id="pass1" type="password" name="user_password2"
                                   ></td>
                            <td>
                                <pre> *</pre>
                            </td>
                        </tr>
                       
                        <tr>
                            <td><label>Phone-Number:</label></td>
                            <td><input class="form-control , box" id="tel" type="tel" name="user_tel"></td>
                            <td>
                                <pre> *</pre>
                            </td>
                        </tr>
                        <tr>
                            <td><label>Gender:</label></td>
                            <td>
                                <input class="form-check-input" id="gender" type="radio" name="user_gender"
                                    value="Male">Male
                                <input class="form-check-input" id="gender" type="radio" name="user_gender"
                                    value="Female">Female
                            </td>
                            <td>
                                <pre> *</pre>
                            </td>
                        </tr>
                        <tr>
                            <td><label>Country:</label></td>
                            <td><select name="user_country" id="country">
                                    <option>Chooes your country</option>
                                    <option value="Yemen">Yemen</option>
                                    <option value="China">China</option>
                                    <option value="KSA">KSA</option>
                                </select></td>
                            <td>
                                <pre> *</pre>
                            </td>
                            </td>
                    <tr>
                            <td><label>Type:</label></td>
                            <td><select name="type" id="t">
                                            <option value="User">User</option>
                                </select></td>
                                
                             
                                <br>
                </tr>
                       
                            <tr>
                            <td>image of passport:</td>
                            <td><input class="form-control , input " type="file" id="fileInput" value="file" name="p_image"></td>
                        
                        <tr> 
                            <td><label class="form-check-label">agree:</label> </td>
                            <td><input class="form-check-input , input" type="checkbox" name="agree" onclick="theChecker();">
                            </td>
                        </tr>
                        
                        <tr>
                            <td></td>
                            <td>
                                <input class="btn btn-primary , input"  type="submit" value="sign in" name="ok">
                                <input class="btn btn-secondary , input" type="reset"  value="Reset" name="reset"
                                    onclick="document.Register.ok.disabled = true || document.Register.agree.checked == false">
                            </td>
                        </tr>

                    </table>
                </fieldset>
                </form>
                
                
                <?php
if (isset($_POST['ok'])) {
    require_once('config.php');

    $name = $_POST['user_name'];
    $passport = $_POST['user_passport'];
    $email = $_POST['user_email'];
    $password = md5($_POST['user_password1']);
    $phone = $_POST['user_tel'];
    $gender = $_POST['user_gender'];
    $country = $_POST['user_country'];
    $type = $_POST['type'];

    // Handle image upload
    if (isset($_FILES['p_image']) && $_FILES['p_image']['error'] == 0) {
        $folder = "image/"; // Folder to save images
        $originalFileName = $_FILES['p_image']['name'];//الصوره واسم الصوره
        $fileTmpPath = $_FILES['p_image']['tmp_name'];
        $fileSize = $_FILES['p_image']['size'];

        // Check if the file is an image
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'svg'];
        $fileExtension = strtolower(pathinfo($originalFileName, PATHINFO_EXTENSION));

        if (!in_array($fileExtension, $allowedExtensions)) {
            echo "امتداد الملف غير مسموح به. المسموح به: jpg, jpeg, png, svg.";
            exit;
        }

        // Check file size (less than 800 KB)
        $maxFileSize = 1024 * 800; // 800 KB
        if ($fileSize > $maxFileSize) {
            echo "حجم الملف يتجاوز 800 كيلوبايت.";
            exit;
        }

        // Create a unique file name
        $uniqueFileName = uniqid() . '_' . time() . '.' . $fileExtension;

        // Move the file to the specified folder
        if (move_uploaded_file($fileTmpPath, $folder . $uniqueFileName)) {
            // Insert data with the unique image file name
            $sql = "INSERT INTO passenger (p_name, p_passport, p_email, p_passworld, p_phone, p_gender, p_country, p_type, p_image)
                    VALUES ('$name', '$passport', '$email', '$password', '$phone', '$gender', '$country', '$type', '$uniqueFileName')";
            $exe = mysqli_query($conn, $sql);
            if (!$exe) {
                echo "Insert Error: " . mysqli_error($conn);
            } else {
                echo "تم إدخال البيانات بنجاح.";
            }
        } else {
            echo "حدث خطأ أثناء تحميل الصورة.";
        }
    } else {
        // Insert data without image
        $sql = "INSERT INTO passenger (p_name, p_passport, p_email, p_passworld, p_phone, p_gender, p_country, p_type)
                VALUES ('$name', '$passport', '$email', '$password', '$phone', '$gender', '$country', '$type')";
        $exe = mysqli_query($conn, $sql);
        if (!$exe) {
            echo "Insert Error: " . mysqli_error($conn);
        } else {
            header('location:index.php');
        }
    }

    // Close the database connection
    mysqli_close($conn);
}

  ?>
  
      
            </div>
            <footer>
                <p> &copy جميع الحقوق محفوظة 2024</p>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa"
        crossorigin="anonymous"></script>
            <script src ="JS/sign.js"></script>
            </footer>
          
        </div>
    </div>
    <!-- JavaScript Bundle with Popper Bootstrap -->
    
    
</body>

</html>