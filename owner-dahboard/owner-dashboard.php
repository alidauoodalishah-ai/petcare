<?php 
session_start();
include "../config.php"; 

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'owner'){
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['id'];

// Counts for top cards
$totalPets = $conn->query("SELECT COUNT(*) as count FROM pets WHERE owner_id='$owner_id'")->fetch_assoc()['count'];
$upcomingAppointments = $conn->query("SELECT COUNT(*) as count FROM appointments a 
                                      JOIN pets p ON a.pet_id=p.id
                                      WHERE p.owner_id='$owner_id' AND a.date >= CURDATE()")->fetch_assoc()['count'];
$completedVaccinations = $conn->query("SELECT COUNT(*) as count FROM vaccinations v 
                                      JOIN pets p ON v.pet_id=p.id 
                                      WHERE p.owner_id='$owner_id' AND v.status='Completed'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Owner Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #f4f6f9;
    color: #333;
}

/* Main content */
.main-content {
    margin-left: 260px;
    padding: 40px;
    transition: all 0.3s ease;
}

h1 {
    font-size: 28px;
    font-weight: 600;
    color: tomato;
    border-left: 6px solid tomato;
    padding-left: 15px;
    margin-bottom: 30px;
}

/* Cards */
.cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 35px;
}

.card {
    flex: 1;
    min-width: 220px;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.25s, box-shadow 0.25s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.card h3 {
    font-size: 18px;
    color: tomato;
    margin-bottom: 12px;
}

.card p {
    font-size: 24px;
    font-weight: 600;
    color: #2c3e50;
}

/* Table */
.table-container {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    overflow-x: auto;
}

.table-container h2 {
    margin-bottom: 20px;
    color: tomato;
    font-size: 20px;
    font-weight: 600;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
    min-width: 600px;
}

th, td {
    padding: 12px 10px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

th {
    background: tomato;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
}

tr:nth-child(even) {
    background: #f9f9f9;
}

tr:hover {
    background: #ffe5e0;
}

/* Responsive */
@media (max-width: 992px) {
    .cards {
        flex-direction: column;
    }
}

@media (max-width: 768px) {
    .main-content {
        margin-left: 0;
        padding: 25px;
    }
}

@media (max-width: 480px) {
    h1 {
        font-size: 22px;
    }
    .card p {
        font-size: 20px;
    }
    .table-container {
        padding: 20px;
    }
    table {
        width: 100%;
        min-width: 0;
    }
    table, thead, tbody, th, td, tr {
        display: block;
        width: 100%;
    }
    thead {
        display: none;
    }
    tr {
        margin-bottom: 15px;
        border-radius: 8px;
        padding: 12px;
        background: #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
    td {
        display: flex;
        justify-content: space-between;
        padding: 10px 5px;
        font-size: 14px;
        border: none;
    }
    td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #555;
    }
}
</style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1>Welcome, <?php echo $_SESSION['name']; ?></h1>

    <div class="cards">
        <div class="card">
            <h3>Total Pets</h3>
            <p><?php echo $totalPets; ?></p>
        </div>
        <div class="card">
            <h3>Upcoming Appointments</h3>
            <p><?php echo $upcomingAppointments; ?></p>
        </div>
        <div class="card">
            <h3>Completed Vaccinations</h3>
            <p><?php echo $completedVaccinations; ?></p>
        </div>
    </div>

    <div class="table-container">
        <h2>My Pets</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Age</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT * FROM pets WHERE owner_id='$owner_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                            <td data-label='ID'>".$row['id']."</td>
                            <td data-label='Name'>".$row['name']."</td>
                            <td data-label='Type'>".$row['type']."</td>
                            <td data-label='Age'>".$row['age']."</td>
                            <td data-label='Status'>".$row['status']."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No pets found</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
