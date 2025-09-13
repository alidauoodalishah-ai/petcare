<div class="hamburger">
    ☰
</div>

<div class="sidebar" id="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin-dashboard.php">Dashboard</a>
    <a href="view-pets.php">View Pets</a>
    <a href="add-pet.php">Add Pet</a>
    <a href="appointments.php">Appointments</a>
    <a href="vaccination.php">Vaccinations</a>
    <a href="users.php">Manage Users</a>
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
