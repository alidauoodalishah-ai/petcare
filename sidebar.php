<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shelter Dashboard</title>
  <link rel="stylesheet" href="shelter-dashboard.css">
</head>
<body>

<div class="hamburger">☰</div>

<div class="sidebar">
  <h2>Shelter Panel</h2>
  <a href="./shelter-dashboard.php">Dashboard</a>
  <a href="./shelter-animals.php">Manage Pets</a>
  <a href="./shelter-adoptions.php">Adoptions</a>
  <a href="./shelter-appointments.php">Appointments</a>
  <a href="./shelter-reports.php">Reports</a>
  <a href="./logout.php">Logout</a>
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
