<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../index.php"); 
    exit; 
}
require_once("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");

$sql = "SELECT b.*, c.city_name FROM bikes b 
        LEFT JOIN cities c ON c.id = b.city_id
        ORDER BY b.id DESC";
$res = $conn->query($sql);
?>
<div class="container py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
      <h4 class="mb-0"><i class="fa-solid fa-bicycle me-2"></i>Bikes</h4>
      <a href="add_bike.php" class="btn btn-primary">
        <i class="fa-solid fa-plus-circle me-1"></i> Add Bike
      </a>
    </div>

    <div class="card-body">
      <?php if(isset($_GET['added'])): ?>
        <div class="alert alert-success">Bike added successfully.</div>
      <?php elseif(isset($_GET['updated'])): ?>
        <div class="alert alert-success">Bike updated successfully.</div>
      <?php elseif(isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Bike deleted successfully.</div>
      <?php endif; ?>

      <div class="table-responsive mt-3 shadow-sm">
        <table class="table table-hover table-bordered align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th><i class="fa-solid fa-hashtag me-1"></i>ID</th>
              <th><i class="fa-solid fa-image me-1"></i>Image</th>
              <th><i class="fa-solid fa-building me-1"></i>Brand</th>
              <th><i class="fa-solid fa-bicycle me-1"></i>Bike Name</th>
              <th><i class="fa-solid fa-city me-1"></i>City</th>
              <th><i class="fa-solid fa-money-bill-wave me-1"></i>Price/hr</th>
              <th><i class="fa-solid fa-calendar-day me-1"></i>Price/day</th>
              <th><i class="fa-solid fa-gauge-simple-high me-1"></i>CC</th>
              <th><i class="fa-solid fa-road me-1"></i>Mileage</th>
              <th><i class="fa-solid fa-weight-hanging me-1"></i>Weight</th>
              <th><i class="fa-solid fa-gas-pump me-1"></i>Fuel Capacity</th>
              <th><i class="fa-solid fa-vault me-1"></i>Security Deposit</th>
              <th><i class="fa-solid fa-car-burst me-1"></i>ABS</th>
              <th><i class="fa-solid fa-circle-info me-1"></i>Status</th>
              <th><i class="fa-solid fa-gear me-1"></i>Action</th>
            </tr>
          </thead>

          <tbody>
            <?php while($row = $res->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td>
                  <?php if(!empty($row['bike_image'])): ?>
                    <img src="../assets/images/bikes/<?= htmlspecialchars($row['bike_image']) ?>" 
                         class="img-thumbnail" style="max-width: 80px;">
                  <?php else: ?>
                    <span class="text-muted">No Image</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['bike_brand'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['bike_name']) ?></td>
                <td><?= htmlspecialchars($row['city_name']) ?></td>
                <td>₹<?= number_format($row['price'], 2) ?></td>
                <td>₹<?= number_format($row['price_per_day'], 2) ?></td>
                <td><?= htmlspecialchars($row['cc'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['mileage'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['weight'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['fuel_capacity'] ?? '-') ?></td>
                <td>₹<?= number_format($row['security_deposit'], 2) ?></td>
                <td><?= htmlspecialchars($row['abs'] ?? '-') ?></td>
                <td>
                  <?php $badgeClass = $row['status'] == 'Available' ? 'success' : 'secondary'; ?>
                  <span class="badge bg-<?= $badgeClass ?>">
                    <i class="fa-solid fa-circle me-1" style="font-size: 0.7rem;"></i>
                    <?= $row['status'] ?>
                  </span>
                </td>
                <td class="d-flex justify-content-center gap-2">
                  <a href="edit_bike.php?id=<?= $row['id'] ?>" 
                     class="btn btn-sm btn-outline-warning" title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                  </a>
                  <a href="delete_bike.php?id=<?= $row['id'] ?>" 
                     class="btn btn-sm btn-outline-danger"
                     onclick="return confirm('Delete this bike?');" title="Delete">
                    <i class="fa-solid fa-trash"></i> Delete
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include("../includes/footer.php"); ?>
