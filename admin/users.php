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
    <title>Manage Users</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1>Manage Users</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT id, name, email, role FROM users";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                    <td data-label='ID'>".$row['id']."</td>
                    <td data-label='Name'>".$row['name']."</td>
                    <td data-label='Email'>".$row['email']."</td>
                    <td data-label='Role'>".$row['role']."</td>
                  </tr>";
            
                }
            } else {
                echo "<tr><td colspan='4'>No users found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>


