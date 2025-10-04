<?php
include "connection.php";
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
if(!$connection->error){
    if(isset($_POST["create"])){
        $name =test_input($_POST['name']) ;
       
        $email = test_input($_POST['email']) ;
        $pass =password_hash(test_input($_POST['password']),PASSWORD_BCRYPT) ;
    
    
        $sql = "INSERT INTO users (name,email,password) VALUES ('$name','$email','$pass')";
        $result= $connection->query($sql);
        if($result){
            
            session_start();
            $_SESSION['msg'] = "تم انشاء الحساب بنجاح , قم بتسجيل الدخول" ;
            
            header("Location:login.php");
            exit;
        }else{
            echo "يوجد خطأ";
        }

}
}



?>


<<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Account</title>

  <!-- رابط Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

  <div class="card shadow-lg p-4" style="width: 400px;">
    <h2 class="text-center mb-3">Create Account</h2>
    <p class="text-center text-muted">The New You!</p>

    <form method="post">
      <div class="mb-3">
        <label for="name" class="form-label">First Name</label>
        <input type="text" class="form-control" id="name" placeholder="NAME" name="name" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Your Email</label>
        <input type="email" class="form-control" id="email" placeholder="EMAIL" name="email" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Your Password</label>
        <input type="password" class="form-control" id="password" placeholder="PASSWORD" name="password" required>
      </div>

      <button type="submit" name="create" class="btn btn-primary w-100">Create Account</button>
    </form>

    <div class="text-center mt-3">
      <a href="login.php">Have an account? Login</a>
    </div>
  </div>

  <!-- سكربت Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
