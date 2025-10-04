<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>News Management System</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- العنوان -->
  <div class="container text-center my-5">
    <h1 class="display-5 fw-bold">News Management System</h1>
  </div>

  <!-- القائمة -->
  <div class="container">
    <div class="card shadow-lg border-0 rounded-3">
      <div class="card-body">
        <ul class="list-group list-group-flush">
          <li class="list-group-item">
            <a href="addCategory.php"  class="text-decoration-none">➕ Add Category</a>
          </li>
          <li class="list-group-item">
           <a href="viewAllCategorys.php" class="text-decoration-none"> 📑 All Categorys</a>
          </li>
          <li class="list-group-item">
            <a href="viewAllNews.php" class="text-decoration-none"> 📰 All News</a>
          </li>
          <li class="list-group-item">
            <a href="addNews.php" class="text-decoration-none"> ✍️ Add News</a>
          </li>
          <li class="list-group-item text-danger">
            <a href="viewDeletedNews.php" class="text-decoration-none"> 🗑️ Deleted News</a>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
