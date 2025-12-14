<?php
require_once __DIR__ . "/admin/config/db.php";

$bike_id = isset($_GET['bike_id']) ? (int)$_GET['bike_id'] : 0;
$city = isset($_GET['city']) ? htmlspecialchars($_GET['city']) : '';

$stmt = $conn->prepare("SELECT * FROM bikes WHERE id = ?");
$stmt->bind_param("i", $bike_id);
$stmt->execute();
$result = $stmt->get_result();
$bike = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $bike ? htmlspecialchars($bike['bike_name']) . " - BreezeBike" : "Bike Not Found" ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include "navbar.php"; ?>

<div class="container py-4">

  <!-- ✅ City Banner -->
  <?php if (!empty($city)): ?>
    <div class="alert alert-info text-center fw-semibold rounded-pill shadow-sm mb-4">
      <i class="bi bi-geo-alt-fill text-primary"></i> Selected City: 
      <span class="text-dark"><?= htmlspecialchars($city); ?></span>
    </div>
  <?php endif; ?>

  <!-- ✅ Bike Details -->
  <?php if ($bike): ?>
    <div class="row g-4 bg-white rounded-4 shadow-sm p-4">

      <!-- Left Column -->
      <div class="col-md-6">
        <img src="admin/assets/images/bikes/<?= htmlspecialchars($bike['bike_image']); ?>" 
             class="img-fluid rounded mb-3 shadow-sm" 
             alt="<?= htmlspecialchars($bike['bike_name']); ?>">

        <h3 class="text-primary fw-bold"><?= htmlspecialchars($bike['bike_name']); ?></h3>
        <h6 class="text-muted mb-3">Brand: <?= htmlspecialchars($bike['bike_brand']); ?></h6>

        <div class="mb-4">
          <h5 class="text-dark fw-semibold mb-2">
            <i class="bi bi-info-circle-fill text-primary me-2"></i>Bike Overview
          </h5>
          <p class="text-muted">
            This <?= htmlspecialchars($bike['bike_name']); ?> from <?= htmlspecialchars($bike['bike_brand']); ?> 
            offers a fuel-efficient performance with a <?= htmlspecialchars($bike['cc']); ?> CC engine, 
            mileage of <?= htmlspecialchars($bike['mileage']); ?> km/l, 
            and a robust design weighing <?= htmlspecialchars($bike['weight']); ?> kg.
          </p>
        </div>

        <ul class="list-group list-group-flush mb-3">
          <li class="list-group-item"><strong>Engine:</strong> <?= htmlspecialchars($bike['cc']); ?> CC</li>
          <li class="list-group-item"><strong>Mileage:</strong> <?= htmlspecialchars($bike['mileage']); ?> km/l</li>
          <li class="list-group-item"><strong>Weight:</strong> <?= htmlspecialchars($bike['weight']); ?> kg</li>
          <li class="list-group-item"><strong>Fuel Capacity:</strong> <?= htmlspecialchars($bike['fuel_capacity']); ?> L</li>
          <li class="list-group-item"><strong>Status:</strong> 
            <span class="badge <?= $bike['status'] === 'Available' ? 'bg-success' : 'bg-secondary'; ?>">
              <?= htmlspecialchars($bike['status']); ?>
            </span>
          </li>
          <li class="list-group-item"><strong>Security Deposit:</strong> ₹<?= number_format($bike['security_deposit'], 0); ?></li>
          <li class="list-group-item"><strong>Rent:</strong> 
            ₹<?= number_format($bike['price'], 0); ?>/Hour | ₹<?= number_format($bike['price_per_day'], 0); ?>/Day
          </li>
        </ul>
      </div>

      <!-- Right Column -->
      <div class="col-md-6 d-flex flex-column justify-content-center align-items-center text-center">
        <i class="bi bi-calendar-check display-3 text-primary mb-3"></i>
        <h4 class="fw-semibold mb-3">Ready to Ride?</h4>
        <p class="text-muted">Select pickup & drop time to book your ride.</p>
        <button type="button" class="btn btn-primary px-4 py-2 mt-2" data-bs-toggle="modal" data-bs-target="#bookingModal">
          <i class="bi bi-bag-check-fill me-2"></i> Book Now
        </button>
      </div>
    </div>
  <?php else: ?>
    <div class="alert alert-danger text-center mt-5">
      Bike not found or unavailable.
    </div>
  <?php endif; ?>
</div>

<!-- ✅ Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow">
      <form action="checkout.php" method="GET" id="bookingForm">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="bookingModalLabel">
            <i class="bi bi-calendar-check text-primary me-2"></i>Book Bike
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="bike_id" value="<?= $bike['id']; ?>">
          <input type="hidden" name="city" value="<?= htmlspecialchars($city); ?>">

          <div class="mb-3">
            <label for="pickDate" class="form-label">Pickup Date & Time</label>
            <input type="datetime-local" class="form-control" name="pickDate" id="pickDate" required>
          </div>

          <div class="mb-3">
            <label for="dropDate" class="form-label">Drop Date & Time</label>
            <input type="datetime-local" class="form-control" name="dropDate" id="dropDate" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle"></i> Cancel
          </button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-bag-check-fill"></i> Confirm Booking
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ JS for date validation -->
<script>
  const bookingForm = document.getElementById('bookingForm');
  const pickDate = document.getElementById('pickDate');
  const dropDate = document.getElementById('dropDate');

  bookingForm.addEventListener('submit', function (e) {
    const pickup = new Date(pickDate.value);
    const drop = new Date(dropDate.value);

    if (!pickup || !drop || pickup >= drop) {
      e.preventDefault();
      alert("Please ensure drop time is after pickup time.");
    }
  });
</script>

</body>
</html>
