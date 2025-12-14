<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../index.php"); 
    exit; 
}

require_once("../config/db.php");
require_once("../includes/function.php"); // where upload_image, delete_image_if_exists are

if (!isset($_GET['id'])) { 
    header("Location: bike_list.php"); 
    exit; 
}
$id = (int) $_GET['id'];

$bikeStmt = $conn->prepare("SELECT * FROM bikes WHERE id=?");
$bikeStmt->bind_param("i", $id);
$bikeStmt->execute();
$bike = $bikeStmt->get_result()->fetch_assoc();
if (!$bike) { 
    header("Location: bike_list.php"); 
    exit; 
}

$cities = $conn->query("SELECT id, city_name FROM cities ORDER BY city_name ASC");
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bike_name = trim($_POST['bike_name']);
    $bike_brand = trim($_POST['bike_brand']);
    $bike_overview = trim($_POST['bike_overview']);
    $city_id   = (int) $_POST['city_id'];
    $price     = (float) $_POST['price'];
    $price_per_day = (float) $_POST['price_per_day'];
    $abs = $_POST['abs'] ?? 'No';
    $mileage = trim($_POST['mileage']);
    $weight = trim($_POST['weight']);
    $cc = trim($_POST['cc']);
    $status = $_POST['status'] ?? 'Available';

    $currentImg = $bike['bike_image'];
    $remove = isset($_POST['remove_image']);
    $newImg = $currentImg;

    if ($remove) {
        delete_image_if_exists(__DIR__ . '/../assets/images/bikes', $currentImg);
        $newImg = null;
    }

    if (!empty($_FILES['bike_image']['name'])) {
        $imgErr = null;
        $filename = upload_image('bike_image', __DIR__ . '/../assets/images/bikes', $imgErr);
        if ($filename === false) {
            $error = $imgErr;
        } else {
            if ($currentImg) delete_image_if_exists(__DIR__ . '/../assets/images/bikes', $currentImg);
            $newImg = $filename;
        }
    }

    if (!$error) {
        $stmt = $conn->prepare("UPDATE bikes 
            SET bike_name=?, bike_brand=?, bike_overview=?, bike_image=?, city_id=?, price=?, price_per_day=?, abs=?, mileage=?, weight=?, cc=?, status=?
            WHERE id=?");

        $stmt->bind_param("ssssiddsssssi", $bike_name, $bike_brand, $bike_overview, $newImg, $city_id, $price, $price_per_day, $abs, $mileage, $weight, $cc, $status, $id);

        if ($stmt->execute()) {
            header("Location: bike_list.php?updated=1");
            exit;
        } else {
            $error = "DB Error: " . $conn->error;
        }
    }
}
?>
<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>

<div class="container py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
      <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Bike</h4>
      <a href="bike_list.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
    <div class="card-body">
      <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="row g-4">

  <div class="col-md-6">
    <label class="form-label">Bike Name</label>
    <input type="text" name="bike_name" value="<?= htmlspecialchars($bike['bike_name']) ?>" class="form-control form-control-lg" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">Bike Brand</label>
    <input type="text" name="bike_brand" value="<?= htmlspecialchars($bike['bike_brand']) ?>" class="form-control form-control-lg" required>
  </div>

  <div class="col-md-12">
    <label class="form-label">Bike Overview</label>
    <textarea name="bike_overview" class="form-control form-control-lg" rows="3"><?= htmlspecialchars($bike['bike_overview']) ?></textarea>
  </div>

  <div class="col-md-6">
    <label class="form-label">City</label>
    <select name="city_id" class="form-select form-select-lg" required>
      <?php while($c = $cities->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>" <?= $c['id']==$bike['city_id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($c['city_name']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="col-md-6">
    <label class="form-label">ABS</label>
    <select name="abs" class="form-select form-select-lg">
      <option value="Yes" <?= $bike['abs']=='Yes'?'selected':''; ?>>Yes</option>
      <option value="No" <?= $bike['abs']=='No'?'selected':''; ?>>No</option>
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Mileage</label>
    <input type="text" name="mileage" value="<?= htmlspecialchars($bike['mileage']) ?>" class="form-control form-control-lg">
  </div>

  <div class="col-md-4">
    <label class="form-label">Weight</label>
    <input type="text" name="weight" value="<?= htmlspecialchars($bike['weight']) ?>" class="form-control form-control-lg">
  </div>

  <div class="col-md-4">
    <label class="form-label">Engine CC</label>
    <input type="text" name="cc" value="<?= htmlspecialchars($bike['cc']) ?>" class="form-control form-control-lg">
  </div>

  <div class="col-md-6">
    <label class="form-label">Price per Hour</label>
    <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($bike['price']) ?>" class="form-control form-control-lg" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">Price per Day</label>
    <input type="number" step="0.01" name="price_per_day" value="<?= htmlspecialchars($bike['price_per_day']) ?>" class="form-control form-control-lg" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">Status</label>
    <select name="status" class="form-select form-select-lg">
      <option <?= $bike['status']=='Available'?'selected':''; ?>>Available</option>
      <option <?= $bike['status']=='Unavailable'?'selected':''; ?>>Unavailable</option>
    </select>
  </div>

  <div class="col-md-6">
    <label class="form-label d-block">Current Image</label>
    <?php if($bike['bike_image']): ?>
      <img src="../assets/images/bikes/<?= htmlspecialchars($bike['bike_image']) ?>" class="img-thumbnail mb-2" style="max-width:120px;">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="remove_image" id="removeBikeImg">
        <label class="form-check-label" for="removeBikeImg">Remove current image</label>
      </div>
    <?php else: ?>
      <span class="text-muted">No image</span>
    <?php endif; ?>
  </div>

  <div class="col-md-12">
    <label class="form-label">Replace Image (optional)</label>
    <input type="file" name="bike_image" class="form-control" accept="image/*">
  </div>

  <div class="col-12 d-flex justify-content-end gap-2">
    <button class="btn btn-primary btn-lg"><i class="bi bi-save me-1"></i> Save Changes</button>
    <a href="bike_list.php" class="btn btn-outline-secondary btn-lg">Cancel</a>
  </div>
</form>


<?php include("../includes/footer.php"); ?>
