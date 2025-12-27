<?php
require_once("header2.php");
require_once('nav.php');

?>
<?php
if (isset($_GET['ed'])) {
    $countryNo = $_GET['ed'];
    require_once('../config.php');

    // استعلام لجلب البيانات
    $sql = "SELECT * FROM country WHERE C_id = '$countryNo'";
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        die("Select Error:".mysqli_error($conn)); // عرض رسالة الخطأ
    }

    // تحقق مما إذا كانت هناك بيانات
    if ($row = mysqli_fetch_assoc($result)) {
        $countryNo = $row['C_id'];
        $countryName = $row['C_name'];
        $countryPrice = $row['C_price'];
       // $time = $row['T_time'];

        if (isset($_POST['edit'])) {
            // الحصول على البيانات المدخلة
            $countryNo = $_POST['countryNo'];
            $countryName = $_POST['countryName'];
            $countryPrice = $_POST['price'];
            $imag = $_POST['imag'];
            // جملة SQL للتحديث
            $sql = "UPDATE country SET 
                   C_name ='$countryName',  
                    C_price='$countryPrice'
                    C_imag = '$imag'
                    WHERE C_id='$countryNo'";

            // تنفيذ الاستعلام
            $result = mysqli_query($conn, $sql);
                   
            if (!$result) {
                die("Update Error: " . mysqli_error($conn)); // عرض رسالة الخطأ
            } else {
                header('Location: country.php'); // إعادة التوجيه بعد النجاح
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
                    <td><label for="passwordInput1">Country number:</label></td>
                    <td><input class="form-control" id="pass" type="number"value = "<?php echo  $row['C_id']?>" name="countryNo"
                            placeholder=""></td>
                    <td>
                        <pre> *</pre>
                   <td>
                   <td><label for="passwordInput1">name:</label></td>
                    <td><input class="form-control" id="pass" type="text"value = "<?php echo $row['C_name']?>" name="countryName"
                            placeholder=""></td>
                    <td>
                   </td> 
                 
                <tr>
                    <td><label for="passwordInput1">price:</label></td>
                    <td><input class="form-control" id="pass" type="text"value = "<?php echo $row['C_price']?>" name="price"
                            placeholder=""></td>
                    <td>
                        <pre> *</pre>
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