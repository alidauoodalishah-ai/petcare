<?php
session_start();
include "../config.php";
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Add Appointment
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $pet_id = $_POST['pet_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $description = $_POST['description'];

    $sql = "INSERT INTO appointments (pet_id, date, time, description) VALUES ('$pet_id', '$date', '$time', '$description')";
    $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointments</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1>Appointments</h1>

    <!-- Add Appointment Form -->
    <form method="POST">
        <label>Select Pet:</label>
        <select name="pet_id" required>
            <?php
            $result = $conn->query("SELECT id, name FROM pets");
            while($row = $result->fetch_assoc()){
                echo "<option value='".$row['id']."'>".$row['name']."</option>";
            }
            ?>
        </select><br><br>

        <label>Date:</label>
        <input type="date" name="date" required><br><br>

        <label>Time:</label>
        <input type="time" name="time" required><br><br>

        <label>Description:</label>
        <input type="text" name="description"><br><br>

        <button type="submit">Add Appointment</button>
    </form>

    <hr>

    <!-- View Appointments -->
    <h2>All Appointments</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Pet</th>
                <th>Date</th>
                <th>Time</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT appointments.id, pets.name as pet, appointments.date, appointments.time, appointments.description 
                    FROM appointments 
                    JOIN pets ON appointments.pet_id = pets.id";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                            <td>".$row['id']."</td>
                            <td>".$row['pet']."</td>
                            <td>".$row['date']."</td>
                            <td>".$row['time']."</td>
                            <td>".$row['description']."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No appointments found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
