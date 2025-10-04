<?php
session_start();

include "connection.php";



if(!$connection->error){
    if(isset($_POST["login"])){
    $email =$_POST['email'];
    $pass =$_POST['password'];

    $result = $connection->query( "SELECT * FROM users WHERE email='$email'");
    if($result->num_rows>0){
      $data=$result->fetch_assoc();
      if(password_verify($pass,$data["password"])){
        $_SESSION["authUser"]=$data;
        header("Location:DashBoard.php");
        exit;
      }else{
        echo"كلمة المرور غير صحيحه!";


        }

      
      
    }else{
        echo "يوجد خطأ";
    }

}
}
?>








<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Log In</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

  <div class="container" style="max-width: 400px;">
    <div class="card shadow-lg border-0 rounded-3">
      <div class="card-body p-4">
        <h1 class="h3 mb-3 text-center">Log In</h1>

        <!-- مكان الرسالة (اذا في Session msg) -->
        <?php
        
        if(isset($_SESSION['msg'])){
            echo "<div class='alert alert-success text-center'>".$_SESSION['msg']."</div>";
            unset($_SESSION['msg']);
        }
        ?>

        <form action="" method="post">
          <div class="mb-3">
            <label for="email" class="form-label">Your Email</label>
            <input type="email" class="form-control" id="email" placeholder="Enter your email" name="email" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Your Password</label>
            <input type="password" class="form-control" id="password" placeholder="Enter your password" name="password" required>
          </div>

          <button type="submit" class="btn btn-primary w-100" name="login">Login Now</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
