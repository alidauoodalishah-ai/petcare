<?php
session_start();
include "../config.php";

// Vet login check
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'vet') {
    header("Location: ./login.php");
    exit();
}

$vet_id = $_SESSION['id'];

// Vet ke patients ke vaccinations fetch karna
$sql = "SELECT vaccinations.id, pets.name AS pet_name, users.name AS owner_name, 
               vaccinations.vaccine_name, vaccinations.date, vaccinations.status
        FROM vaccinations
        JOIN pets ON vaccinations.pet_id = pets.id
        JOIN users ON pets.owner_id = users.id
        WHERE vaccinations.vet_id = ?
        ORDER BY vaccinations.date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vet_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Vet Vaccinations</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #fdf2f0;
    color: #333;
}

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
    margin-bottom: 25px;
}

/* Table container */
.table-container {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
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
    z-index: 2;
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
.status-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 13px;
    display: inline-block;
    text-align: center;
}
.status-completed {
    background: #28a745;
    color: #fff;
}
.status-pending {
    background: #ff9800;
    color: #fff;
}

/* Responsive Table (Mobile) */
@media (max-width: 768px) {
    .main-content { margin-left: 0; padding: 25px; }
    table, thead, tbody, th, td, tr { display: block; width: 100%; }
    thead { display: none; }

    tbody tr {
        margin-bottom: 15px;
        border-radius: 12px;
        padding: 12px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 12px;
        font-size: 14px;
        border-bottom: 1px solid #f1f1f1;
    }

    td::before {
        content: attr(data-label);
        font-weight: 600;
        color: tomato;
        text-transform: capitalize;
    }

    td:last-child { border-bottom: none; }
}
</style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main-content">
    <h1>Vaccinations</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pet Name</th>
                    <th>Owner Name</th>
                    <th>Vaccine</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td data-label="ID"><?= htmlspecialchars($row['id']) ?></td>
                            <td data-label="Pet Name"><?= htmlspecialchars($row['pet_name']) ?></td>
                            <td data-label="Owner Name"><?= htmlspecialchars($row['owner_name']) ?></td>
                            <td data-label="Vaccine"><?= htmlspecialchars($row['vaccine_name']) ?></td>
                            <td data-label="Date"><?= htmlspecialchars($row['date']) ?></td>
                            <td data-label="Status">
                                <span class="status-badge <?= strtolower($row['status']) == 'completed' ? 'status-completed' : 'status-pending' ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6">No vaccinations found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
