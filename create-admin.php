<?php
include "config.php";

$name = "Main Admin";
$email = "admin@gmail.com";
$pass = password_hash("admin123", PASSWORD_BCRYPT); 

$role = "admin";


$conn->query("DELETE FROM users WHERE email='$email'");


$sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$pass', '$role')";

if ($conn->query($sql)) {
    echo "✅ Admin created successfully!<br>";
    echo "Email: $email<br>Password: admin123";
} else {
    echo "❌ Error: " . $conn->error;
}
?>
