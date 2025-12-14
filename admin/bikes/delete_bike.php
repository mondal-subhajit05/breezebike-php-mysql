<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../index.php"); 
    exit; 
}

require_once("../config/db.php");
require_once("../includes/function.php"); // ✅ Include your helper functions

if (!isset($_GET['id'])) { 
    header("Location: bike_list.php"); 
    exit; 
}
$id = (int) $_GET['id'];

// Get bike image name
$stmt = $conn->prepare("SELECT bike_image FROM bikes WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$img = $res['bike_image'] ?? null;

// Delete bike from DB
$del = $conn->prepare("DELETE FROM bikes WHERE id=?");
$del->bind_param("i", $id);
$del->execute();

// Delete image file if exists
if ($img) {
    delete_image_if_exists(__DIR__ . '/../assets/images/bikes', $img);
}

// Redirect back
header("Location: bike_list.php?deleted=1");
exit;
