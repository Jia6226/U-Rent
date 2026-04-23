<?php
session_start();
include("conn.php");

if (isset($_POST['loginBtn'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // --- Check USER table ---
  $sql_user = "SELECT * FROM user WHERE username='$username' AND password='$password'";
  $result_user = mysqli_query($con, $sql_user);
  $row_user = mysqli_fetch_assoc($result_user);

  if ($row_user) {
    $_SESSION['role'] = 'user'; 
    $_SESSION['username'] = $row_user['username'];
    $_SESSION['user_id'] = $row_user['user_id'];
    header("Location: userdashboard.php");
    exit();
  }

  // --- Check ADMIN table ---
  $sql_admin = "SELECT * FROM admin WHERE name='$username' AND password='$password'";
  $result_admin = mysqli_query($con, $sql_admin);
  $row_admin = mysqli_fetch_assoc($result_admin);

  if ($row_admin) {
    $_SESSION['role'] = 'admin'; 
    $_SESSION['name'] = $row_admin['name'];
    $_SESSION['admin_id'] = $row_admin['admin_id'];
    header("Location: admin_dashboard.php");
    exit();
  }

  // --- Check GREENVERIFIER table ---
  $sql_verifier = "SELECT * FROM greenverifier WHERE name='$username' AND password='$password'";
  $result_verifier = mysqli_query($con, $sql_verifier);
  $row_verifier = mysqli_fetch_assoc($result_verifier);

  if ($row_verifier) {
    $_SESSION['role'] = 'green_verifier'; 
    $_SESSION['name'] = $row_verifier['name'];
    $_SESSION['gv_id'] = $row_verifier['gv_id'];
    header("Location: gv-home.php");
    exit();
  }

  // --- If none matched ---
  echo "<script>alert('Login failed');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URent Login Page</title>

    <style>
      body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background-image: url("https://d2908q01vomqb2.cloudfront.net/77de68daecd823babbb58edb1c8e14d7106e83bb/2024/02/16/Sustainability-Adobe-2024-2-1260x630.png");
        background-size:cover;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        position: relative;
      }

      body::before{
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-color: white;
        opacity: 0.35;
        z-index: -1;
      }

      .header {
        position: absolute;
        top: 20px;
        left: 20px;
        font-size: 25px;
        font-weight: bold;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
      }

      .header img{
        height: 40px;
      }

      .login-box {
        width: 90%;
        max-width: 360px;
        padding: 40px 30px;
        background-color: #d4f7dc;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        border-radius: 10px;
        text-align: center;
        margin: auto;
      }

      .login-box h2 {
        margin-bottom: 10px;
        font-size: 22px;
        color: #333;
      }

      .login-box p {
        font-size: 14px;
        color: #666;
        margin-bottom: 25px;
      }

      .login-box input[type="text"],
      .login-box input[type="password"] {
        width: 85%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
      }

      .login-box button {
        width: 100%;
        padding: 12px;
        margin-top: 10px;
        background-color: #28a745; /* Green */
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
      }

      .login-box button:hover {
        background-color: #218838;
      }

      @media screen and (max-width: 640px) {
      body {
        height: auto;          
        padding: 20px 0;      
      }

      .header {
        font-size: 18px;       
        top: 10px;
        left: 10px;
      }

      .header img {
        height: 30px;          
      }

      .login-box {
        width: 80%;            
        max-width: none;       
        padding: 20px 15px;  
        margin: 60px; 
      }

      .login-box h2 {
        font-size: 18px;     
      }

      .login-box p {
        font-size: 12px;    
        margin-bottom: 15px;
      }

      .login-box input[type="text"],
      .login-box input[type="password"] {
        width: 80%;         
        padding: 10px;
        font-size: 13px;
      }

      .login-box button {
        font-size: 14px; 
        padding: 10px;
      }
    }
    </style>
</head>

<body>
  <div class="header">
    <img src="urent logo.png" alt="Urent logo">
    Urent
  </div>

  <div class="login-box">
    <h2>WELCOME!</h2>
    <p>Rent What You Need. Share What You Have.</p>
    <form method="post" action="">
      <label>Username</label>
      <input type="text" placeholder="Enter your username." name="username" required>

      <label>Password</label>
      <input type="password" placeholder="Enter your password." name="password" required>

      <button type="submit" name="loginBtn">Login</button>
      <button type="button" onclick="window.location.href='register.php'">Haven't have account? Register Now</button>
    </form>
  </div>
</body>
</html>
