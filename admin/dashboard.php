<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: index.php"); exit; }
require_once("config/db.php");
include("includes/header.php");
include("includes/sidebar.php");

$cities = $conn->query("SELECT COUNT(*) c FROM cities")->fetch_assoc()['c'] ?? 0;
$bikes  = $conn->query("SELECT COUNT(*) c FROM bikes")->fetch_assoc()['c'] ?? 0;
$users  = $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'] ?? 0;
$books  = $conn->query("SELECT COUNT(*) c FROM bookings")->fetch_assoc()['c'] ?? 0;

?>

<div class="container-fluid my-4">
  <h3 class="mb-4 fw-bold text-primary">Dashboard Overview</h3>
  <div class="row g-4">

    <!-- Cities Card -->
    <div class="col-md-6 col-xl-3">
      <div class="card text-white bg-primary h-100 shadow-sm border-0">
        <div class="card-body text-center">
          <i class="bi bi-geo-alt-fill fs-1 mb-2 d-block"></i>
          <h6 class="text-uppercase fw-semibold">Cities</h6>
          <div class="display-6 fw-bold"><?= $cities ?></div>
        </div>
      </div>
    </div>

    <!-- Bikes Card -->
    <div class="col-md-6 col-xl-3">
      <div class="card text-white bg-success h-100 shadow-sm border-0">
        <div class="card-body text-center">
          <i class="bi bi-bicycle fs-1 mb-2 d-block"></i>
          <h6 class="text-uppercase fw-semibold">Bikes</h6>
          <div class="display-6 fw-bold"><?= $bikes ?></div>
        </div>
      </div>
    </div>

    <!-- Users Card -->
    <div class="col-md-6 col-xl-3">
      <div class="card text-white bg-warning h-100 shadow-sm border-0">
        <div class="card-body text-center">
          <i class="bi bi-people-fill fs-1 mb-2 d-block"></i>
          <h6 class="text-uppercase fw-semibold">Users</h6>
          <div class="display-6 fw-bold"><?= $users ?></div>
        </div>
      </div>
    </div>

    <!-- Bookings Card -->
    <div class="col-md-6 col-xl-3">
      <div class="card text-white bg-danger h-100 shadow-sm border-0">
        <div class="card-body text-center">
          <i class="bi bi-journal-check fs-1 mb-2 d-block"></i>
          <h6 class="text-uppercase fw-semibold">Bookings</h6>
          <div class="display-6 fw-bold"><?= $books ?></div>
        </div>
      </div>
    </div>

  </div>
</div>


<?php include("includes/footer.php"); ?>
