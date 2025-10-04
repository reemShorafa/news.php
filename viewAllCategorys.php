<?php
include "connection.php";


$res = $connection->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض البيانات</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">قائمة الفئات</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-primary text-center">
                <tr>
                    <th>اسم الفئة</th>
                </tr>
            </thead>
            <tbody>
                <?php if($res->num_rows != 0){?>
                    <?php while($row = $res->fetch_assoc()){ ?>
                        <tr class="text-center">
                            <td><?= $row['name'] ?></td>
                        </tr>
                    <?php } ?>
                <?php } else{ ?>
                    <tr>
                        <td class="text-center">لا توجد بيانات</td>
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
