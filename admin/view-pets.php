<?php 
session_start();
include "../config.php";
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Pets</title>
    <link rel="stylesheet" href="admin-style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1>All Pets</h1>

    <div class="table-container">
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
