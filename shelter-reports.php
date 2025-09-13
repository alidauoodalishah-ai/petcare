<?php
session_start();
include "./config.php"; 

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'shelter'){
    header("Location: login.php");
    exit();
}

$shelter_id = $_SESSION['id'];

// Query with new breed column
$sql = "SELECT p.id, p.name AS pet_name, p.type, p.breed, 
               IF(a.id IS NOT NULL, 'Adopted', 'Available') AS adoption_status,
               a.adoption_date,
               (SELECT COUNT(*) FROM appointments ap WHERE ap.pet_id = p.id) AS total_appointments
        FROM pets p
        LEFT JOIN adoptions a ON p.id = a.pet_id
        WHERE p.shelter_id = '$shelter_id'
        ORDER BY p.id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Reports</title>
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
    padding: 40px;
}
h1 {
    font-size: 26px;
    font-weight: 600;
    color: #0056b3;
    border-left: 6px solid #0056b3;
    padding-left: 12px;
    margin-bottom: 25px;
}
.table-container {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
}
th, td {
    padding: 12px 10px;
    border-bottom: 1px solid #eee;
    text-align: left;
}
th {
    background: tomato;
    color: #fff;
    text-transform: uppercase;
}
tr:nth-child(even) {
    background: #f9f9f9;
}
tr:hover {
    background: #e6f0ff;
}
</style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1>My Reports</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Pet ID</th>
                    <th>Pet Name</th>
                    <th>Type</th>
                    <th>Breed</th>
                    <th>Adoption Status</th>
                    <th>Adoption Date</th>
                    <th>Total Appointments</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        echo "<tr>
                                <td>".$row['id']."</td>
                                <td>".$row['pet_name']."</td>
                                <td>".$row['type']."</td>
                                <td>".($row['breed'] ?? '-')."</td>
                                <td>".$row['adoption_status']."</td>
                                <td>".($row['adoption_date'] ?? '-')."</td>
                                <td>".$row['total_appointments']."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No data found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
