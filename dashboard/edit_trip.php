<?php
require_once("header2.php");
require_once('nav.php');
?>
<?php
if (isset($_GET['ed'])) {
    $trip = $_GET['ed'];
    require_once('../config.php');

    // استعلام لجلب البيانات
    $sql = "SELECT * FROM trip WHERE T_id = '$trip'";
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        die("Select Error: " . mysqli_error($conn)); // عرض رسالة الخطأ
    }

    // تحقق مما إذا كانت هناك بيانات
    if ($row = mysqli_fetch_assoc($result)) {
        $trip = $row['T_id'];
        $passport = $row['p_passport'];
        $country = $row['C_id'];
        $time = $row['T_time'];

        if (isset($_POST['edit'])) {
            // الحصول على البيانات المدخلة
            $passport = $_POST['passport'];
            $country = $_POST['Country'];
            $time = $_POST['go'];

            // جملة SQL للتحديث
            $sql = "UPDATE trip SET 
                    p_passport='$passport',  
                    C_id='$country',
                    T_time='$time' 
                    WHERE T_id='$trip'";

            // تنفيذ الاستعلام
            $result = mysqli_query($conn, $sql);
                   
            if (!$result) {
                die("Update Error: " . mysqli_error($conn)); // عرض رسالة الخطأ
            } else {
                header('Location: trip.php'); // إعادة التوجيه بعد النجاح
                exit(); // إنهاء السكربت بعد إعادة التوجيه
            }
        }
    } else {
        echo "No record found."; // رسالة في حال عدم وجود بيانات
    }
} else {
    echo "No trip ID provided."; // رسالة في حال عدم توفير معرف الرحلة
}

// إغلاق الاتصال بعد الانتهاء من جميع العمليات
mysqli_close($conn);
?>

<hr>
    <form name="User" id="edit_user" action="" method="POST" enctype="multipart/form-data">
            <table class="table">
            <tr>
                    <td><label for="passwordInput1">Trip:</label></td>
                    <td><input class="form-control" id="pass" type="number"value = "<?php echo  $row['T_id']?>" name="trip"
                            placeholder=""></td>
                    <td>
                        <pre> *</pre>
                    </td>
                 
                <tr>
                    <td><label for="passwordInput1">passport:</label></td>
                    <td><input class="form-control" id="pass" type="number"value = "<?php echo $row['p_passport']?>" name="passport"
                            placeholder=""></td>
                    <td>
                        <pre> *</pre>
                    </td>
                </tr>
                <tr>
                 <td>
                <label>Country</label><br>
                  <select class="input" value="<?php echo $row['C_id']?>" name="Country">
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
                  <input  class ="input" type="datetime-local" id="goingTime" value="<?php echo $row['T_time']?>" name="go"><br>

                    </td>
                </tr>
                   
                             
                                    <td>
                                        <input class="btn btn-success" type="submit" value="edit" name="edit">
                                        <a href="./users.php" class="btn btn-danger">Cancel</a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </form>
                   