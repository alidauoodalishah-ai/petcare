<?php 
session_start();
include "../config.php";
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Insert new pet
if(isset($_POST['add_pet'])){
    $owner_id = $_POST['owner_id'];
    $name     = $_POST['name'];
    $type     = $_POST['type'];
    $age      = $_POST['age'];
    $status   = $_POST['status'];

    $sql = "INSERT INTO pets (owner_id, name, type, age, status) 
            VALUES ('$owner_id', '$name', '$type', '$age', '$status')";
    
    if($conn->query($sql)){
        $message = "✅ Pet added successfully!";
    } else {
        $message = "❌ Error: ".$conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Pet</title>
    <link rel="stylesheet" href="admin-style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main-content">
 
<h1>Add Pet</h1>
    <?php if(isset($message)) echo "<p style='color:green;'>$message</p>"; ?>

    <div class="form-container">
        <form method="POST">
            <label>Owner:</label>
            <select name="owner_id" required>
                <option value="">-- Select Owner --</option>
                <?php
                $owners = $conn->query("SELECT id, name FROM users WHERE role='owner'");
                while($o = $owners->fetch_assoc()){
                    echo "<option value='".$o['id']."'>".$o['name']."</option>";
                }
                ?>
            </select><br><br>

            <label>Pet Name:</label>
            <input type="text" name="name" required><br><br>

            <label>Type:</label>
            <input type="text" name="type" placeholder="Dog, Cat..." required><br><br>

            <label>Age:</label>
            <input type="number" name="age" required><br><br>

            <label>Status:</label>
            <select name="status">
                <option value="Pending">Pending</option>
                <option value="Vaccinated">Vaccinated</option>
            </select><br><br>

            <button type="submit" name="add_pet">Add Pet</button>
        </form>
    </div>
</div>

</body>
</html>
