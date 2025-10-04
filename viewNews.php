<?php
include "connection.php";
$res = $connection->query("SELECT news.*, categories.name as cat FROM news 
JOIN categories ON news.category_id=categories.id WHERE deleted=0");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض الأخبار</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php
    if(isset($_GET["deleted"])){
        if($_GET["deleted"]==true){
            echo"<div class='alert alert-success text-center mt-3'>
        ✅ تم الحذف بنجاح!
      </div>";
        }
    }


    ?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">قائمة الأخبار</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>العنوان</th>
                    <th>الفئة</th>
                    <th>التفاصيل</th>
                    <th>الصورة</th>
                    <th>خيارات</th>
                </tr>
            </thead>
            <tbody>
                <?php if($res->num_rows != 0){ ?>
                    <?php while($n = $res->fetch_assoc()){?>
                        <tr class="text-center">
                            <td><?= htmlspecialchars($n['title']) ?></td>
                            <td><?= htmlspecialchars($n['cat']) ?></td>
                            <td><?= htmlspecialchars($n['details']) ?></td>
                            <td>
                                <?php if($n['image']): ?>
                                    <img src="uploads/<?= $n['image'] ?>" class="img-thumbnail" style="width:100px;">
                                <?php else: ?>
                                    لا توجد صورة
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="editNew.php?id=<?= $n['id'] ?>" class="btn btn-sm btn-warning">تعديل</a>
                                <a href="deleteNews.php?id=<?= $n['id'] ?>" class="btn btn-sm btn-danger"
                                   >حذف</a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php }else{ ?>
                    <tr>
                        <td colspan="5" class="text-center">لا توجد أخبار</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
