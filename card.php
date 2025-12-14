<?php
require_once __DIR__ . "/admin/config/db.php";

// Get city_id from URL
$city_id = isset($_GET['city_id']) ? (int)$_GET['city_id'] : 0;
$city_name = isset($_GET['city']) ? htmlspecialchars($_GET['city']) : "";

// Fetch bikes for that city
if ($city_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM bikes WHERE city_id = ? ORDER BY id ASC");
    $stmt->bind_param("i", $city_id);
    $stmt->execute();
    $bikes = $stmt->get_result();
} else {
    $bikes = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>BreezeBike - Available Bikes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card:hover {
      transform: translateY(-5px);
      transition: 0.3s ease-in-out;
    }
    .bike-specs span {
      display: inline-block;
      margin-right: 8px;
      font-size: 0.9rem;
    }
    .bike-image {
      height: 180px;
      object-fit: cover;
    }
  </style>
</head>
<body class="bg-light">

<?php include "navbar.php"; ?>

<div class="container py-5">
  <h3 class="mb-4 text-center text-primary">
    <?php if ($city_name): ?>
      Bikes Available in <?= $city_name ?>
    <?php else: ?>
      Available Bikes
    <?php endif; ?>
  </h3>

  <div id="bike-accordion" class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
    <?php if ($bikes && $bikes->num_rows > 0): ?>
      <?php while($bike = $bikes->fetch_assoc()): ?>
        <?php $collapseId = 'price-'.$bike['id']; ?>
        <div class="col">
          <div class="card h-100 shadow-sm border-0 rounded-4 bg-white">
            <?php if (!empty($bike['bike_image'])): ?>
              <img src="admin/assets/images/bikes/<?= htmlspecialchars($bike['bike_image']); ?>" class="card-img-top bike-image rounded-top" alt="<?= htmlspecialchars($bike['bike_name']); ?>">
            <?php else: ?>
              <img src="image/logo.png" class="card-img-top bike-image" alt="No Image">
            <?php endif; ?>

            <div class="card-body d-flex flex-column">
              <h5 class="card-title text-uppercase text-primary"><?= htmlspecialchars($bike['bike_name']); ?></h5>
              <div class="bike-specs mb-2 text-muted">
                <span><strong>Brand:</strong> <?= htmlspecialchars($bike['bike_brand']); ?></span><br>
                <span><strong>Engine:</strong> <?= htmlspecialchars($bike['cc']); ?> CC</span><br>
                <span><strong>Mileage:</strong> <?= htmlspecialchars($bike['mileage']); ?> km/l</span><br>
                <span><strong>Weight:</strong> <?= htmlspecialchars($bike['weight']); ?> kg</span><br>
                <span><strong>Fuel:</strong> <?= htmlspecialchars($bike['fuel_capacity']); ?> L</span><br>
                <span><strong>Status:</strong> 
                  <span class="badge <?= ($bike['status'] == 'Available') ? 'bg-success' : 'bg-secondary'; ?>">
                    <?= htmlspecialchars($bike['status']); ?>
                  </span>
                </span><br>
                <span><strong>Deposit:</strong> ₹<?= number_format($bike['security_deposit'], 0); ?></span>
              </div>
            </div>

            <div class="card-footer bg-white border-top-0 d-flex gap-2 justify-content-between align-items-center">
              <button
                class="btn btn-outline-warning btn-sm"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#<?= $collapseId; ?>"
                aria-expanded="false"
                aria-controls="<?= $collapseId; ?>">Rent Price
              </button>

              <!-- ✅ Book Now: goes to bike-details -->
              <a href="bike-details.php?bike_id=<?= $bike['id']; ?>&city=<?= urlencode($city_name); ?>" class="btn btn-primary btn-sm">
                Book Now
              </a>
            </div>

            <!-- Price Collapse -->
            <div id="<?= $collapseId; ?>" class="collapse" data-bs-parent="#bike-accordion">
              <div class="text-center bg-warning text-dark py-2 fw-semibold rounded-bottom">
                ₹<?= number_format($bike['price'], 0); ?> / Hour &nbsp; | &nbsp;
                ₹<?= number_format($bike['price_per_day'], 0); ?> / Day
              </div>
            </div>

          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col">
        <div class="alert alert-warning text-center w-100">
          No bikes available in this city. <br>
          <a href="city.php" class="btn btn-sm btn-primary mt-2">Back to Cities</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
