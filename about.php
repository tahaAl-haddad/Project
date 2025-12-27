<?php
require_once('header2.php');
?>
        <!-- main  -->
        <div class="row">
                <div class="col-2"></div>
                <div class="col-8">
                <h1>About Us</h1>
                <?php
                        require_once('config.php');
                        $sql="select * from about_us order by about_id desc";
                        $exe=mysqli_query($conn,$sql);
                        $row=mysqli_fetch_assoc($exe);
                        $text=$row['about_text'];
                        echo "<p>$text</p>";
                        mysqli_close($conn);
                ?>
                </div>
                <div class="col-2"></div>
        </div>
   