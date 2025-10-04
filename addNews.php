<?php
session_start();
include "connection.php";
if(!$connection->error){
    if(isset($_POST["add"])){

       $title = $_POST['title'];
       $cat = $_POST['category'];
       $details = $_POST['details'];
       $user = $_SESSION["authUser"]['id'];

    // رفع صورة
    $imgName = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "uploads/".$imgName);

  $result = $connection->query("INSERT INTO news(title,category_id,details,image,user_id)
    VALUES('$title','$cat','$details','$imgName','$user')");
if($result){
    echo "<div class='alert alert-success text-center mt-3'>
             ✅ تم إضافة الخبر بنجاح!
          </div>";
} else {
    echo "<div class='alert alert-danger text-center mt-3'>
             ❌ خطأ: " . $connection->error . "
          </div>";
}

}
}

?>



<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة خبر</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
            <h4>إضافة خبر جديد</h4>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <!-- العنوان -->
                <div class="mb-3">
                    <label for="title" class="form-label">العنوان:</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>

                <!-- الفئة -->
                <div class="mb-3">
                    <label for="category" class="form-label">الفئة:</label>
                    
                    <?php

                       $result = mysqli_query($connection, "SELECT * FROM categories");
                       ?>

                        <select class="form-select" id="category" name="category" required>
                    <?php while($cat = mysqli_fetch_assoc($result)){ ?>
                  <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                    <?php } ?>
                      </select>

                   
                </div>

                <!-- التفاصيل -->
                <div class="mb-3">
                    <label for="details" class="form-label">التفاصيل:</label>
                    <textarea class="form-control" id="details" name="details" rows="5" placeholder="أدخل تفاصيل الخبر هنا..."></textarea>
                </div>

                <!-- الصورة -->
                <div class="mb-3">
                    <label for="image" class="form-label">الصورة:</label>
                    <input type="file" class="form-control" id="image" name="image">
                </div>

                <!-- زر الإرسال -->
                <div class="text-center">
                    <button type="submit" name="add" class="btn btn-success px-4">إضافة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
