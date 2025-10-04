<?php
include "connection.php";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $name = $_POST['name'];
    $result=$connection->query("INSERT INTO categories(name) VALUES('$name')");
    if($result){
        echo "تمت إضافة الفئة بنجاح!"; 
    }
   
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة فئة</title>

  <!-- رابط Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

  <div class="card shadow-lg p-4" style="width: 400px;">
    <h2 class="text-center mb-3">Add new Category</h2>

    <form method="post">
      <div class="mb-3">
        <label for="name" class="form-label">Category Name</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="أدخل اسم الفئة" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Save</button>
    </form>

  </div>

  <!-- سكربت Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

