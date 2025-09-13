<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Owner Dashboard</title>
  <link rel="stylesheet" href="owner-dashboard.css">
</head>
<body>


<div class="hamburger">☰</div>


<div class="sidebar">
  <h2>Owner Panel</h2>
  <a href="owner-dashboard.php">Dashboard</a>
  <a href="owner-pets.php">My Pets</a>
  <a href="owner-vaccinations.php">Vaccinations</a>
  <a href="owner-appointments.php">My Appointments</a>
  <a href="../logout.php">Logout</a>
</div>


<div class="overlay"></div>

 

<script>
    
const hamburger = document.querySelector(".hamburger");
const sidebar = document.querySelector(".sidebar");
const overlay = document.querySelector(".overlay");

hamburger.addEventListener("click", () => {
  sidebar.classList.toggle("active");
  overlay.classList.toggle("active");
});

overlay.addEventListener("click", () => {
  sidebar.classList.remove("active");
  overlay.classList.remove("active");
});

document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") {
    sidebar.classList.remove("active");
    overlay.classList.remove("active");
  }
});
</script>
</body>
</html>
