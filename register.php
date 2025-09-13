<?php
include "config.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = "";
$message_class = "";

if (isset($_POST['register'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role  = $_POST['role'];

    $sql = "INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$pass','$role')";
    if ($conn->query($sql) === TRUE) {
        $message = "✅ Registration Successful! <a href='login.php'>Login Here</a>";
        $message_class = "success";
    } else {
        $message = "❌ Error: " . $conn->error;
        $message_class = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Pet Care System</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; }
  body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    background: linear-gradient(135deg, #ff7f66, #ff6347);
  }
  .register-container {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 420px;
    text-align: center;
  }
  .register-container h2 {
    margin-bottom: 25px;
    color: #333;
    font-weight: 600;
  }
  .register-container input,
  .register-container select {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    border: 1.5px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: border 0.3s, box-shadow 0.3s;
  }
  .register-container input:focus,
  .register-container select:focus {
    border-color: #ff6347;
    box-shadow: 0 0 8px rgba(255,99,71,0.4);
  }
  .register-container button {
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
  .register-container button:hover {
    background: #e5533d;
    transform: translateY(-2px);
  }
  .register-container p {
    margin-top: 15px;
    font-size: 14px;
  }
  .register-container a {
    color: #ff6347;
    text-decoration: none;
    font-weight: 500;
  }
  .register-container a:hover {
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
  .success {
    background: #e6ffe6;
    color: #027500;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 14px;
    margin: 10px 0;
    text-align: left;
  }
  @media (max-width: 480px) {
    .register-container {
      padding: 25px;
    }
  }
</style>
</head>
<body>
<div class="register-container">
  <h2>Register</h2>
  <?php if($message != "") { echo "<div class='$message_class'>$message</div>"; } ?>
  <form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <select name="role" required>
      <option value="">-- Select Role --</option>
      <option value="owner">Pet Owner</option>
      <option value="vet">Veterinarian</option>
      <option value="shelter">Animal Shelter</option>
    </select>
    <button type="submit" name="register">Register</button>
  </form>
  <p>Already have an account? <a href="login.php">Login Here</a></p>
</div>
</body>
</html>
