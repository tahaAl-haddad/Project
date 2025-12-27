<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <<link rel="stylesheet" href="css/sign.css">

</head>
<body>
    <?php
    if (isset($_POST['submit'])) { // Check if the form was submitted
        require_once('config.php');
       
        $image = $_FILES['image'];
        
        // Check if there were any errors during upload
        if ($image['error'] === UPLOAD_ERR_OK) {
            $targetDir = "image/"; // Define the target directory

            // Ensure the destination directory exists
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true); // Create directory if it doesn't exist
            }

            $fil_p = $targetDir . basename($image['name']); // Use basename for safety
            
            // Move the uploaded file
            if (move_uploaded_file($image["tmp_name"], $fil_p)) {
                echo "تم تحميل الصورة بنجاح!";
                echo "<img src='$fil_p' alt='Uploaded Image'>"; // Display the uploaded image
            } else {
                echo "فشل تحميل الصورة.";
            }
        } else {
            echo "حدث خطأ أثناء تحميل الصورة: " . $image['error'];
        }
       
       
        $sql= "insert into passenger (p_image)
        VALUES (' $image')" ;
        $exe=mysqli_query($conn,$sql);
        if(!$exe){
          die(mysqli_connect_error());
            }
            //header('Location: index.php');
         mysqli_close($conn);
    }
    ?>
    
    <form action="" method="post" enctype="multipart/form-data">
        <label for="image">الصورة:</label>
        <input type="file" name="image" id="image" required>
        <input type="submit" name="submit" value="add"> <!-- Changed name to 'submit' -->
    </form>
                 
   <?php
   if(isset($_POST['submit'])){
        require_once('config.php');
        $image = $_POST['image'];
       
       
        $sql= "insert into passenger (p_image)
        VALUES ('$image')" ;
        $exe=mysqli_query($conn,$sql);
        if(!$exe){
          die(mysqli_connect_error());
            }
            //header('Location: index.php');
         mysqli_close($conn);

                      

    }
        ?>
</body>
</html>
