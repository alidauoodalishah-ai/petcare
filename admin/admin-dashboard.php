<?php 
session_start();
include "../config.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Counts for top cards
$totalPets = $conn->query("SELECT COUNT(*) as count FROM pets")->fetch_assoc()['count'];
$vaccinatedPets = $conn->query("SELECT COUNT(*) as count FROM pets WHERE status='Vaccinated'")->fetch_assoc()['count'];
$totalAppointments = $conn->query("SELECT COUNT(*) as count FROM appointments")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin-style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1>Welcome, Admin</h1>

    <!-- Top Cards -->
    <div class="cards">
        <div class="card">
            <h3>Total Pets</h3>
            <p><?php echo $totalPets; ?></p>
        </div>
        <div class="card">
            <h3>Vaccinated Pets</h3>
            <p><?php echo $vaccinatedPets; ?></p>
        </div>
        <div class="card">
            <h3>Appointments</h3>
            <p><?php echo $totalAppointments; ?></p>
        </div>
    </div>

    <!-- Pets Table -->
    <div class="table-container">
        <h2>All Pets List</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Owner</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Age</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT pets.id, users.name as owner, pets.name, pets.type, pets.age, pets.status 
                        FROM pets 
                        JOIN users ON pets.owner_id = users.id";
                $result = $conn->query($sql);

                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        echo "<tr>
                                <td>".$row['id']."</td>
                                <td>".$row['owner']."</td>
                                <td>".$row['name']."</td>
                                <td>".$row['type']."</td>
                                <td>".$row['age']."</td>
                                <td>".$row['status']."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No pets found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
