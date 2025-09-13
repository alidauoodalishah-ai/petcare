<?php
session_start();
include "./config.php"; // Database connection

// Check if user is logged in and is a shelter
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'shelter'){
    header("Location: login.php");
    exit();
}

$shelter_id = $_SESSION['id'];

// Fetch appointments for this shelter's pets
$sql = "SELECT a.id, p.name AS pet_name, a.date, a.time, a.description, a.status 
        FROM appointments a
        JOIN pets p ON a.pet_id = p.id
        WHERE p.shelter_id = '$shelter_id'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Appointments</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #f4f6f9;
    color: #333;
}
.main-content {
    margin-left: 260px;
    padding: 20px;
}
h1 {
    font-size: 24px;
    font-weight: 600;
    color: #0056b3;
    border-left: 6px solid #0056b3;
    padding-left: 12px;
    margin-bottom: 20px;
}
.table-container {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
    min-width: 600px; /* scroll trigger for small screens */
}
th, td {
    padding: 12px 10px;
    border-bottom: 1px solid #eee;
    text-align: left;
    white-space: nowrap;
}
th {
    background: tomato;
    color: #fff;
    text-transform: uppercase;
    font-size: 14px;
}
tr:nth-child(even) {
    background: #f9f9f9;
}
tr:hover {
    background: #e6f0ff;
}

/* ===== Responsive Styles ===== */
@media (max-width: 768px) {
    .main-content {
        margin-left: 0;
        padding: 15px;
    }
    .table-container {
        overflow-x: hidden;
        padding: 10px;
    }
    table, thead, tbody, th, td, tr {
        display: block;
        width: 100%;
    }
    thead {
        display: none; /* hide table header */
    }
    tr {
        margin-bottom: 15px;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        padding: 10px;
    }
    td {
        display: flex;
        justify-content: space-between;
        padding: 8px 10px;
        border: none;
        border-bottom: 1px solid #eee;
        font-size: 14px;
    }
    td:last-child {
        border-bottom: none;
    }
    td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #0056b3;
    }
}
</style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1>My Adoptions</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pet</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Description</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        echo "<tr>
                                <td data-label='ID'>".$row['id']."</td>
                                <td data-label='Pet'>".$row['pet_name']."</td>
                                <td data-label='Date'>".$row['date']."</td>
                                <td data-label='Time'>".$row['time']."</td>
                                <td data-label='Description'>".$row['description']."</td>
                                <td data-label='Status'>".$row['status']."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No appointments found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
