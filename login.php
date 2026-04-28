<?php 
include 'db.php'; 
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login - Library System</title>
  <style>
    body { font-family: Arial; background-color: #f0f0f0; }
    form { width: 300px; margin: 100px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px #999; }
    input { width: 100%; padding: 10px; margin: 10px 0; }
    input[type="submit"] { background: #4CAF50; color: white; border: none; cursor: pointer; }
  </style>
</head>
<body>

<h2 align="center">🔐 Admin Login</h2>

<form method="POST">
  <input type="text" name="username" placeholder="Username" required>
  <input type="password" name="password" placeholder="Password" required>
  <input type="submit" name="login" value="Login">
</form>

<?php
if(isset($_POST['login'])){
    
  $username = $_POST['username'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
  $result = $conn->query($sql);

  if($result->num_rows > 0){
    $_SESSION['username'] = $username;
    echo "<script>alert('Login successful'); window.location='index.php';</script>";
  } else {
    echo "<script>alert('Invalid username or password');</script>";
  }
}
?>

</body>
</html>