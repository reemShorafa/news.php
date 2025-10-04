<?php
$id = (int)($_GET['id'] ?? 0);
include "connection.php";

if($id <= 0){
    die("❌ معرف الخبر غير صحيح");
}

// جلب بيانات الخبر
$res = $connection->query("SELECT * FROM news WHERE id=$id");
if($res->num_rows == 1){
    $news = $res->fetch_assoc();
} else {
    die("❌ الخبر غير موجود");
}

if(isset($_POST["update"])){
   $title   = $_POST['new_title'];
   $cat     = $_POST['new_category'];
   $details = $_POST['new_details'];

   $imgName = $news['image']; // الصورة القديمة
   if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
       $tmp = $_FILES['image']['tmp_name'];
       $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
       $imgName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
       move_uploaded_file($tmp, "uploads/".$imgName);
   }

   $sql = "UPDATE news SET 
              title='$title', 
              category_id='$cat', 
              details='$details', 
              image='$imgName' 
           WHERE id=$id";

   if($connection->query($sql)){
    header("Location: viewNews.php?updated==true");
       
   } else {
       echo "<div class='alert alert-danger text-center mt-3'>❌ خطأ: ".$connection->error."</>";
   }
}
?>






<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تعديل الخبر</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
            <h4>تعديل الخبر</h4>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <!-- العنوان -->
                <div class="mb-3">
                    <label for="title" class="form-label">العنوان:</label>
                    <input type="text" class="form-control" id="title" name="new_title" required
                           value="<?= htmlspecialchars($news['title']) ?>">
                </div>

                <!-- الفئة -->
                <div class="mb-3">
                    <label for="category" class="form-label">الفئة:</label>
                    <select class="form-select" id="category" name="new_category" required>
                        <?php
                        $cats = $connection->query("SELECT * FROM categories");
                        while($c = $cats->fetch_assoc()){ ?>
                            <option value="<?= $c['id'] ?>" <?= $c['id']==$news['category_id']?'selected':'' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- التفاصيل -->
                <div class="mb-3">
                    <label for="details" class="form-label">التفاصيل:</label>
                    <textarea class="form-control" id="details" name="new_details" rows="5"><?= htmlspecialchars($news['details']) ?></textarea>
                </div>

                <!-- الصورة -->
                <div class="mb-3">
                    <label for="image" class="form-label">الصورة:</label>
                    <input type="file" class="form-control" id="image" name="image" accept="">
                    <?php if($news['image']): ?>
                        <img src="uploads/<?= $news['image'] ?>" class="img-thumbnail mt-2" style="width:150px;">
                    <?php endif; ?>
                </div>

                <!-- زر التحديث -->
                <div class="text-center">
                    <button type="submit" name="update" class="btn btn-success px-4">تحديث الخبر</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>