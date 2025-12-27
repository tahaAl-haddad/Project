<?php
require_once('header2.php');
require_once('nav.php');

  
?>
<?php
if (isset($_POST['added'])) {
    require_once('../config.php');

    // Retrieve form data
    $name = $_POST['name'];
    $passport = $_POST['passport'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); // Fixed typo: $pasword -> $password
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $country = $_POST['country'];
    $type = $_POST['type'];

    // Handle image upload
    if (isset($_FILES['p_image']) && $_FILES['p_image']['error'] == 0) {
        $folder = "../image/"; // Folder to save images
        $originalFileName = $_FILES['p_image']['name'];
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
            $result = mysqli_query($conn, $sql);
            if (!$result) {
                echo "Insert Error: " . mysqli_error($conn);
            } else {
                header('location: index.php');
                exit(); // Stop further execution
            }
        } else {
            echo "حدث خطأ أثناء تحميل الصورة.";
        }
    } else {
        // Insert data without image
        $sql = "INSERT INTO passenger (p_name, p_passport, p_email, p_passworld, p_phone, p_gender, p_country, p_type)
                VALUES ('$name', '$passport', '$email', '$password', '$phone', '$gender', '$country', '$type')";
        $result = mysqli_query($conn, $sql);
        if (!$result) {
            echo "Insert Error: " . mysqli_error($conn);
        } else {
            header('location: index.php');
            exit(); // Stop further execution
        }
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
<!-- main change -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2>Add Users</h2>
    <hr>
    <form name="User" id="edit_user" action="" method="POST" enctype="multipart/form-data">
            <table class="table">
                <tr>
                    <td><label class="form-label">Name:</label></td>
                    <td><input class="form-control" id="name" type="text" name="name"
                            placeholder="full name"></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                    <td><label for="passwordInput1">passport:</label></td>
                    <td><input class="form-control" id="pass" type="number" name="passport"
                            placeholder=""></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                    <td><label>Email:</label></td>
                    <td><input class="form-control" id="gm" type="email" name="email" required oninput="checkPasswordMatch()"><br></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                    <td><label>passworld:</label></td>
                    <td><input class="form-control" id="paw" type="password" name="password"></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                     <td><label>Confirm Password:</label></td>
                      <td><input class="form-control" id="pass1" type="password" name="user_password2"></td>
                <tr>
                    <td><label>phone:</label></td>
                    <td><input class="form-control" id="ph" type="number" name="phone"></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>

                <tr>
                    <td><label>Gender:</label></td>
                    <td>
                        <input class="form-check-input" id="gender" type="radio" name="gender"
                            value="Male">Male <br>
                        <input class="form-check-input" id="gender" type="radio" name="gender"
                            value="Female"> Female
                    </td>
                    <td>
                        <pre> *</pre>
                    </td>
                
                
                    <td>
                        <div class="custom-select" name="user_country">
                            <div class="selected-item" name="user_country" onclick="toggleDropdown()">
                            <tr>
                            <td><label>Country:</label></td>
                            <td><select name="country" id="country">
                                    <option>Chooes your country</option>
                                    <option value="Yemen">Yemen</option>
                                    <option value="China">China</option>
                                    <option value="KSA">KSA</option>
                                </select></td>
                                <tr>
                            <td><label>Type:</label></td>
                            <td><select name="type" id="t" >
                                    <option></option>
                                    <option value="User">User</option>
                                    <option value="Admin">Admin</option>
                                </select></td>
                                
                             
                                <br>
                </tr>
                <td>image of passport:</td>
                <td><input class="form-control , input " type="file" id="fileInput" value="file" name="p_image">
            <br>
        </td>
                        
                             
                                    <td>
                                        <input class="btn btn-success" type="submit" value="Add" name="added">
                                        <a href="./index.php" class="btn btn-danger">Cancel</a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </form>
                    

                        
                
                </div>
            </div>
        </div>
    </div>
</main>


 