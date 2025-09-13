<?php
session_start();
include "./config.php"; // Database connection

// Check if user is logged in and is a shelter
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'shelter'){
    header("Location: login.php");
    exit();
}

$shelter_id = $_SESSION['id'];

// Fetch animals belonging to this shelter
$sql = "SELECT id, name, type, age, description, status 
        FROM pets 
        WHERE shelter_id='$shelter_id'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Animals</title>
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
    <h1>My Animals</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Age</th>
                    <th>Description</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        echo "<tr>
                                <td>".$row['id']."</td>
                                <td>".$row['name']."</td>
                                <td>".$row['type']."</td>
                                <td>".$row['age']."</td>
                                <td>".$row['description']."</td>
                                <td>".$row['status']."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No animals found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
