<?php
session_start();
include "../config.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'owner'){
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['id'];
$sql = "SELECT * FROM pets WHERE owner_id='$owner_id'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Pets - Owner Dashboard</title>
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
    margin-left: 260px; /* sidebar width */
    padding: 40px;
    transition: all 0.3s ease;
}

h1 {
    font-size: 28px;
    font-weight: 600;
    color: tomato;
    border-left: 6px solid tomato;
    padding-left: 15px;
    margin-bottom: 25px;
}

/* Table Container */
.table-container {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    overflow-x: auto;
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 15px;
    min-width: 700px;
}

th, td {
    padding: 14px 15px;
    text-align: left;
}

th {
    background: tomato;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
    position: sticky;
    top: 0;
}

tbody tr {
    background: #fff;
    transition: transform 0.2s, box-shadow 0.2s;
}

tbody tr:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

td {
    border-bottom: 1px solid #f1f1f1;
}

/* Status badges */
.status {
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 13px;
    color: #fff;
    display: inline-block;
}

.status.Pending { background: orange; }
.status.Vaccinated { background: green; }
.status.Completed { background: tomato; }

/* Responsive Table for Mobile */
@media (max-width: 768px) {
    .main-content { margin-left: 0; padding: 20px; }

    table {
        border: 0;
        min-width: 0;
    }

    thead { display: none; }

    tbody tr {
        display: block;
        margin-bottom: 20px;
        border-radius: 12px;
        padding: 15px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
        font-size: 14px;
    }

    td::before {
        content: attr(data-label);
        font-weight: 600;
        color: tomato;
        flex: 1;
        text-transform: capitalize;
    }

    td:last-child { border-bottom: 0; }
}
</style>

</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1>My Pets</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Age</th>
                    <th>Status</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        echo "<tr>
                                <td data-label='ID'>".$row['id']."</td>
                                <td data-label='Name'>".$row['name']."</td>
                                <td data-label='Type'>".$row['type']."</td>
                                <td data-label='Age'>".$row['age']."</td>
                                <td data-label='Status'><span class='status ".$row['status']."'>".$row['status']."</span></td>
                                <td data-label='Description'>".$row['description']."</td>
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
