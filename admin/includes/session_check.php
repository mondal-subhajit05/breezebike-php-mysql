<?php
session_start();

// If not logged in, redirect to login page
if (!isset($_SESSION['admin']) || empty($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}
?>

