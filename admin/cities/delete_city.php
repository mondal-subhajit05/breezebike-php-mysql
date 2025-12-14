<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../index.php"); exit; }

require_once("../config/db.php");
require_once("../includes/function.php");

if (!isset($_GET['id'])) { header("Location: city_list.php"); exit; }
$id = (int) $_GET['id'];

// Fetch city image
$cityStmt = $conn->prepare("SELECT city_image FROM cities WHERE id=?");
$cityStmt->bind_param("i", $id);
$cityStmt->execute();
$cityRes = $cityStmt->get_result()->fetch_assoc();
$cityImg = $cityRes['city_image'] ?? null;

// Delete city (will cascade delete bikes if you set ON DELETE CASCADE on FK; if not, bikes remain)
$del = $conn->prepare("DELETE FROM cities WHERE id=?");
$del->bind_param("i", $id);
$del->execute();

// Remove city image file
delete_image_if_exists(__DIR__ . '/../assets/images/cities', $cityImg);

// (Optional) also delete bike images for bikes in this city if they were not cascaded away:
$bikeStmt = $conn->prepare("SELECT bike_image FROM bikes WHERE city_id=?");
$bikeStmt->bind_param("i", $id);
$bikeStmt->execute();
$bikeRes = $bikeStmt->get_result();
while($row = $bikeRes->fetch_assoc()){
  delete_image_if_exists(__DIR__ . '/../assets/images/bikes', $row['bike_image']);
}
// Then remove bikes:
$conn->query("DELETE FROM bikes WHERE city_id={$id}");

header("Location: city_list.php?deleted=1");
exit;
