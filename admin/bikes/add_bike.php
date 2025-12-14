<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

require_once("../config/db.php");
require_once("../includes/function.php");

$cities = $conn->query("SELECT id, city_name FROM cities ORDER BY city_name ASC");
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bike_name       = trim($_POST['bike_name']);
    $bike_brand      = trim($_POST['bike_brand']);
    $bike_overview   = trim($_POST['bike_overview']);
    $city_id         = (int) $_POST['city_id'];
    $price           = (float) $_POST['price'];
    $price_per_day   = (float) $_POST['price_per_day'];
    $abs             = $_POST['abs'] ?? 'No';
    $mileage         = trim($_POST['mileage']);
    $weight          = trim($_POST['weight']);
    $cc              = trim($_POST['cc']);
    $fuel_capacity   = trim($_POST['fuel_capacity']);
    $security_deposit= (float) $_POST['security_deposit'];
    $status          = $_POST['status'] ?? 'Available';

    if ($bike_name === '' || $bike_brand === '' || !$city_id || !$price || !$price_per_day || !$security_deposit) {
        $error = "All required fields must be filled.";
    } else {
        $imgErr = null;
        $filename = upload_image('bike_image', __DIR__ . '/../assets/images/bikes', $imgErr);

        if ($filename === false) {
            $error = $imgErr;
        } else {
            $stmt = $conn->prepare("INSERT INTO bikes 
                (bike_name, bike_brand, bike_overview, bike_image, city_id, price, price_per_day, abs, mileage, weight, cc, fuel_capacity, security_deposit, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

            $stmt->bind_param("ssssiddsssssdss", 
                $bike_name, 
                $bike_brand, 
                $bike_overview, 
                $filename, 
                $city_id, 
                $price, 
                $price_per_day, 
                $abs, 
                $mileage, 
                $weight, 
                $cc, 
                $fuel_capacity, 
                $security_deposit, 
                $status
            );

            if ($stmt->execute()) {
                header("Location: bike_list.php?added=1");
                exit;
            } else {
                if ($filename) delete_image_if_exists(__DIR__ . '/../assets/images/bikes', $filename);
                $error = "DB Error: " . $conn->error;
            }
        }
    }
}
?>
<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>

<div class="container py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0"><i class="bi bi-bicycle me-2"></i>Add Bike</h4>
      <a href="bike_list.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
    <div class="card-body">
      <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="row g-3">

        <div class="col-md-6">
          <label class="form-label">Bike Name *</label>
          <input type="text" name="bike_name" class="form-control form-control-lg" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Bike Brand *</label>
          <input type="text" name="bike_brand" class="form-control form-control-lg" required>
        </div>

        <div class="col-md-12">
          <label class="form-label">Bike Overview</label>
          <textarea name="bike_overview" class="form-control form-control-lg" rows="3"></textarea>
        </div>

        <div class="col-md-6">
          <label class="form-label">City *</label>
          <select name="city_id" class="form-select form-select-lg" required>
            <option value="">Select City</option>
            <?php while($c = $cities->fetch_assoc()): ?>
              <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['city_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">ABS *</label>
          <select name="abs" class="form-select form-select-lg">
            <option value="Yes">Yes</option>
            <option value="No" selected>No</option>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Mileage</label>
          <input type="text" name="mileage" class="form-control form-control-lg" placeholder="e.g. 45 km/l">
        </div>

        <div class="col-md-6">
          <label class="form-label">Weight</label>
          <input type="text" name="weight" class="form-control form-control-lg" placeholder="e.g. 140 kg">
        </div>

        <div class="col-md-6">
          <label class="form-label">Engine CC</label>
          <input type="text" name="cc" class="form-control form-control-lg" placeholder="e.g. 150">
        </div>

        <div class="col-md-6">
          <label class="form-label">Fuel Capacity</label>
          <input type="text" name="fuel_capacity" class="form-control form-control-lg" placeholder="e.g. 12 Litres">
        </div>

        <div class="col-md-6">
          <label class="form-label">Security Deposit (₹) *</label>
          <input type="number" step="0.01" name="security_deposit" class="form-control form-control-lg" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Price per Hour *</label>
          <input type="number" step="0.01" name="price" class="form-control form-control-lg" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Price per Day *</label>
          <input type="number" step="0.01" name="price_per_day" class="form-control form-control-lg" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Status</label>
          <select name="status" class="form-select form-select-lg">
            <option value="Available" selected>Available</option>
            <option value="Unavailable">Unavailable</option>
          </select>
        </div>

        <div class="col-md-12">
          <label class="form-label">Bike Image (jpg/png/webp, ≤2MB)</label>
          <input type="file" name="bike_image" class="form-control" accept="image/*">
        </div>

        <div class="col-12 d-flex justify-content-end gap-2">
          <button class="btn btn-success btn-lg"><i class="bi bi-plus-circle me-1"></i>Add Bike</button>
          <a href="bike_list.php" class="btn btn-outline-secondary btn-lg">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include("../includes/footer.php"); ?>
