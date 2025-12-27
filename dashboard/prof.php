<?php
require_once('header2.php');
require_once('nav.php');
?>




<?php
// التحقق من وجود الجلسة
if (isset($_SESSION['adminId'])) {
    // الاتصال بقاعدة البيانات
    require_once('../config.php');

    // التحقق من الاتصال
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // استعلام مهيأ
    $sql = "SELECT * FROM passenger WHERE p_passport = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        // ربط المعاملات
        $stmt->bind_param("s", $_SESSION['adminId']);

        // تنفيذ الاستعلام
        $stmt->execute();

        // جلب النتيجة
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $name = $row['p_name'];
            // $passport = $row['p_passport'];
            $email = $row['p_email'];
            $phone = $row['p_phone'];
          //  $gender = $row['p_gender'];
            $country = $row['p_country'];
            $type = $row['p_type'];
            $img = $row['p_image'];

        } else {
            $img = "test.png"; // صورة افتراضية إذا لم يتم العثور على صورة
        }
    }
}
?>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .profile-header {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            margin-top: 20px;
        }

        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #25D366;
            /* لون أخضر مشابه لواتساب */
    

        .profile-header h2 {
            margin-top: 15px;
            font-size: 24px;
            color: #333;
        }

        .profile-header p {
            font-size: 16px;
            color: #666;
        }

        /* .profile-details {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-top: 20px;
        } */

        .profile-details h4 {
            color: #25D366;
            /* لون أخضر مشابه لواتساب */
            margin-bottom: 20px;
        }

        .profile-details p {
            font-size: 16px;
            color: #333;
            margin-bottom: 10px;
        }

        .btn-whatsapp {
            background-color: #25D366;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            margin-top: 20px;
        }

        .btn-whatsapp:hover {
            background-color: #128C7E;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <!-- رأس الملف الشخصي -->
        <div class="profile-header">
            <?php
            $imagePath = "../image/" . $img; // المسار النسبي للصورة
            if (file_exists($imagePath)) { // التحقق من وجود الصورة
                echo '<img src="' . $imagePath . '" alt="صورة الملف الشخصي" class="profile-image">';
            } else {
                echo '<img src="upload/test.png" alt="صورة افتراضية" class="profile-image">'; // عرض صورة افتراضية
            }
            ?>
            <h2><?php echo $name; ?></h2>
            <p><b><?php echo $type; ?></p>
        </div>

        <!-- تفاصيل الملف الشخصي -->
        <div class="profile-header">
            <h4>معلومات الاتصال</h4>
            <p><?php echo $email; ?><strong> :Email </strong> </p>
            <p><strong>Phone:</strong> <?php echo $phone ;?></p>
            <p><?php echo $country; ?><strong> :Country</strong> </p>
        </div>
    </div>

    <!-- Bootstrap JS -->

    