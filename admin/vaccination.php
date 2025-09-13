<?php 
session_start();
include "../config.php";
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Add new vaccination
if(isset($_POST['add_vaccine'])){
    $pet_id  = $_POST['pet_id'];
    $vaccine = $_POST['vaccine_name'];
    $date    = $_POST['date'];
    $status  = $_POST['status'];

    $sql = "INSERT INTO vaccinations (pet_id, vaccine_name, date, status) 
            VALUES ('$pet_id', '$vaccine', '$date', '$status')";
    if($conn->query($sql)){
        $message = "✅ Vaccination record added!";
    } else {
        $message = "❌ Error: ".$conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vaccinations</title>
    <link rel="stylesheet" href="admin-style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1>Vaccinations</h1>

    <?php if(isset($message)) echo "<p style='color:green;'>$message</p>"; ?>

    <!-- Vaccination Form -->
    <div class="form-container">
        <h2>Add Vaccination Record</h2>
        <form method="POST">
            <label>Select Pet:</label>
            <select name="pet_id" required>
                <option value="">-- Select Pet --</option>
                <?php
                $pets = $conn->query("SELECT id, name FROM pets");
                while($p = $pets->fetch_assoc()){
                    echo "<option value='".$p['id']."'>".$p['name']."</option>";
                }
                ?>
            </select><br><br>

            <label>Vaccine Name:</label>
            <input type="text" name="vaccine_name" required><br><br>

            <label>Date:</label>
            <input type="date" name="date" required><br><br>

            <label>Status:</label>
            <select name="status">
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
            </select><br><br>

            <button type="submit" name="add_vaccine">Add Vaccination</button>
        </form>
    </div>

    <!-- Vaccinations Table -->
    <div class="table-container">
        <h2>All Vaccinations</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pet</th>
                    <th>Vaccine</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT vaccinations.id, pets.name as pet, vaccinations.vaccine_name, vaccinations.date, vaccinations.status 
                        FROM vaccinations 
                        JOIN pets ON vaccinations.pet_id = pets.id";
                $result = $conn->query($sql);

                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        echo "<tr>
                                <td>".$row['id']."</td>
                                <td>".$row['pet']."</td>
                                <td>".$row['vaccine_name']."</td>
                                <td>".$row['date']."</td>
                                <td>".$row['status']."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No vaccination records found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
