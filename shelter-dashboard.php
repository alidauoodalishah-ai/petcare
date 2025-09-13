<?php
session_start();
include "./config.php"; // Database connection

// Check if user is logged in and is a shelter
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'shelter'){
    header("Location: login.php");
    exit();
}

$shelter_id = $_SESSION['id'];

// Counts for top cards
$totalAnimals = $conn->query("SELECT COUNT(*) as count FROM pets WHERE shelter_id='$shelter_id'")->fetch_assoc()['count'];
$adoptedAnimals = $conn->query("SELECT COUNT(*) as count FROM adoptions WHERE shelter_id='$shelter_id' AND status='Adopted'")->fetch_assoc()['count'];
$pendingRequests = $conn->query("SELECT COUNT(*) as count FROM adoptions WHERE shelter_id='$shelter_id' AND status='Pending'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shelter Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="shelter-dashboard.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* Global */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f9fbfd, #eef3f9);
    color: #333;
    line-height: 1.6;
}

/* Main content */
.main-content {
    margin-left: 260px;
    padding: 40px;
    transition: all 0.3s ease;
}

h1 {
    font-size: 28px;
    font-weight: 700;
    color: #0056b3;
    border-left: 6px solid #0056b3;
    padding-left: 15px;
    margin-bottom: 35px;
    letter-spacing: 0.5px;
}

/* Cards */
.cards {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
    margin-bottom: 40px;
}

.card {
    flex: 1;
    min-width: 240px;
    background: #fff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    text-align: center;
    transition: transform 0.25s, box-shadow 0.25s;
    position: relative;
    overflow: hidden;
    cursor: pointer;
}

.card::after {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(0,86,179,0.05) 20%, transparent 60%);
    transform: rotate(25deg);
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.12);
}

.card h3 {
    font-size: 18px;
    font-weight: 600;
    color: tomato;
    margin-bottom: 15px;
}

.card p {
    font-size: 28px;
    font-weight: 700;
    color: black; /* Numbers in tomato color */
}

/* Table */
.table-container {
    background: #fff;
    padding: 28px;
    border-radius: 14px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    overflow-x: auto;
}

.table-container h2 {
    margin-bottom: 20px;
    color: black;
    font-size: 20px;
    font-weight: 600;
    border-bottom: 2px solid #e6ecf5;
    padding-bottom: 8px;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
    min-width: 600px;
}

th, td {
    padding: 14px 12px;
    border-bottom: 1px solid #f0f0f0;
    text-align: left;
}

th {
    background: tomato;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

tr:nth-child(even) {
    background: #fafafa;
}

tr:hover {
    background: #e6f0ff;
    transition: 0.25s;
}

/* Highlight statuses in tomato */
td[data-label='Status'] {
    font-weight: 600;
    color: tomato;
}

/* Responsive */
@media (max-width: 992px) {
    .cards { flex-direction: column; }
}

@media (max-width: 768px) {
    .main-content { margin-left: 0; padding: 25px; }
    .card { padding: 24px; }
}

@media (max-width: 480px) {
    h1 { font-size: 22px; }
    .card p { font-size: 22px; }
    .table-container { padding: 20px; }
    table { width: 100%; min-width: 0; }
    table, thead, tbody, th, td, tr { display: block; width: 100%; }
    thead { display: none; }
    tr {
        margin-bottom: 16px;
        border-radius: 10px;
        padding: 12px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    td {
        display: flex;
        justify-content: space-between;
        padding: 10px 6px;
        font-size: 14px;
        border: none;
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
    <h1>Welcome, <?php echo $_SESSION['name']; ?></h1>

    <div class="cards">
        <div class="card">
            <h3>Total Animals</h3>
            <p class="count" data-target="<?php echo $totalAnimals; ?>">0</p>
        </div>
        <div class="card">
            <h3>Adopted Animals</h3>
            <p class="count" data-target="<?php echo $adoptedAnimals; ?>">0</p>
        </div>
        <div class="card">
            <h3>Pending Requests</h3>
            <p class="count" data-target="<?php echo $pendingRequests; ?>">0</p>
        </div>
    </div>

    <div class="table-container">
        <h2>Recent Adoption Requests</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Animal</th>
                    <th>Requester</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT a.id, p.name as animal_name, u.name as requester, a.status, a.request_date
                    FROM adoptions a
                    JOIN pets p ON a.pet_id = p.id
                    JOIN users u ON a.user_id = u.id
                    WHERE a.shelter_id='$shelter_id'
                    ORDER BY a.request_date DESC LIMIT 5";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                            <td data-label='ID'>".$row['id']."</td>
                            <td data-label='Animal'>".$row['animal_name']."</td>
                            <td data-label='Requester'>".$row['requester']."</td>
                            <td data-label='Status'>".$row['status']."</td>
                            <td data-label='Date'>".$row['request_date']."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No adoption requests found</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Counter Animation
document.querySelectorAll('.count').forEach(counter => {
    const target = +counter.getAttribute('data-target');
    let count = 0;
    const step = Math.ceil(target / 100); // speed control
    const updateCounter = () => {
        count += step;
        if(count >= target){
            counter.textContent = target;
        } else {
            counter.textContent = count;
            requestAnimationFrame(updateCounter);
        }
    };
    updateCounter();
});
</script>

</body>
</html>
