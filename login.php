<?php 
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "config.php"; 
$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($pass, $user['password'])) {
            $_SESSION['role']  = $user['role'];
            $_SESSION['name']  = $user['name'];
            $_SESSION['email'] = $user['email']; 
            $_SESSION['id']    = $user['id'];    

            if ($user['role'] == "owner") {
                header("Location: ./owner-dahboard/owner-dashboard.php");
            } elseif ($user['role'] == "vet") {
                header("Location: ./vet-dashboard/vet-dashboard.php");
            } elseif ($user['role'] == "shelter") {
                header("Location: shelter-dashboard.php");
            } elseif ($user['role'] == "admin") {
                header("Location: ./admin/admin-dashboard.php");
            } else {
                $error = "❌ Invalid role!";
            }
            exit();
        } else {
            $error = "❌ Invalid Password!";
        }
    } else {
        $error = "❌ User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Pet Care System</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; }
  body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    background: linear-gradient(135deg, #ff7f66, #ff6347);
  }
  .login-container {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 380px;
    text-align: center;
  }
  .login-container h2 {
    margin-bottom: 25px;
    color: #333;
    font-weight: 600;
  }
  .login-container input {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    border: 1.5px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: border 0.3s, box-shadow 0.3s;
  }
  .login-container input:focus {
    border-color: #ff6347;
    box-shadow: 0 0 8px rgba(255,99,71,0.4);
  }
  .login-container button {
    width: 100%;
    padding: 12px;
    background: #ff6347;
    border: none;
    border-radius: 8px;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
    transition: background 0.3s, transform 0.2s;
  }
  .login-container button:hover {
    background: #e5533d;
    transform: translateY(-2px);
  }
  .login-container p {
    margin-top: 15px;
    font-size: 14px;
  }
  .login-container a {
    color: #ff6347;
    text-decoration: none;
    font-weight: 500;
  }
  .login-container a:hover {
    text-decoration: underline;
  }
  .error {
    background: #ffe6e6;
    color: #d8000c;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 14px;
    margin: 10px 0;
    text-align: left;
  }
  @media (max-width: 480px) {
    .login-container {
      padding: 25px;
    }
  }
</style>
</head>
<body>
<div class="login-container">
  <h2>Login</h2>
  <?php if($error != "") { echo "<div class='error'>$error</div>"; } ?>
  <form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
  </form>
  <p>Don't have an account? <a href="register.php">Register Here</a></p>
</div>
</body>
</html>
