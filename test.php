<?php
session_start();

if (!isset($_SESSION['test'])) {
    $_SESSION['test'] = "Session chal raha hai ✅";
}

echo $_SESSION['test'];
?>
