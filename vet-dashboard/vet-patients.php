<?php
session_start();
include "../config.php";

// Vet login check
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'vet') {
    header("Location: login.php");
    exit();
}

$vet_id = $_SESSION['id'];

// Vet ke patients fetch karna (appointments ke zariye pets)
$sql = "SELECT DISTINCT pets.id, pets.name, pets.type, pets.age, pets.status 
        FROM pets
        JOIN appointments ON pets.id = appointments.pet_id
        WHERE appointments.vet_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vet_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Vet Patients</title>
  <link rel="stylesheet" href="./vet-dashboard.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        background: #f4f6f9;
        color: #333;
    }

    .content {
        margin-left: 260px; /* Sidebar ke liye */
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

    /* Table container */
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
        .content { margin-left: 0; padding: 30px; }
    }

    @media (max-width: 768px) {
        h1 { font-size: 24px; }
        .table-container { padding: 20px; }
    }

    @media (max-width: 480px) {
        .content { padding: 20px; }
        h1 { font-size: 20px; }
        table { min-width: 0; }
        table, thead, tbody, th, td, tr { display: block; width: 100%; }
        thead { display: none; }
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
    <h1>My Patients</h1>
    <div class="table-container">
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
          <?php if ($result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td data-label="ID"><?= htmlspecialchars($row['id']) ?></td>
                  <td data-label="Name"><?= htmlspecialchars($row['name']) ?></td>
                  <td data-label="Type"><?= htmlspecialchars($row['type']) ?></td>
                  <td data-label="Age"><?= htmlspecialchars($row['age']) ?></td>
                  <td data-label="Status"><?= htmlspecialchars($row['status']) ?></td>
                </tr>
              <?php endwhile; ?>
          <?php else: ?>
              <tr><td colspan="5">No patients found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
