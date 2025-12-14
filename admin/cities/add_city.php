<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

require_once("../config/db.php");
require_once("../includes/function.php");

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $city = trim($_POST['city_name']);
    if ($city === '') {
        $error = "City name is required.";
    } else {
        $imgError = null;
        $filename = upload_image('city_image', __DIR__ . '/../assets/images/cities', $imgError);
        if ($filename === false) {
            $error = $imgError;
        } else {
            $stmt = $conn->prepare("INSERT INTO cities (city_name, city_image) VALUES (?, ?)");
            $stmt->bind_param("ss", $city, $filename);
            if ($stmt->execute()) {
                header("Location: city_list.php?added=1");
                exit;
            } else {
                if ($filename) {
                    delete_image_if_exists(__DIR__ . '/../assets/images/cities', $filename);
                }
                $error = "DB Error: " . $conn->error;
            }
        }
    }
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="container py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0"><i class="bi bi-building-add me-2"></i>Add City</h4>
      <a href="city_list.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
    <div class="card-body">
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="row g-3 mt-2">
        <div class="col-md-6">
          <label class="form-label">City Name</label>
          <input type="text" name="city_name" class="form-control form-control-lg" placeholder="Enter city name" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">City Image (JPG/PNG/WEBP, ≤2MB)</label>
          <input type="file" name="city_image" class="form-control" accept="image/*">
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 mt-3">
          <button class="btn btn-success btn-lg"><i class="bi bi-plus-circle me-1"></i>Add City</button>
          <a href="city_list.php" class="btn btn-outline-secondary btn-lg">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include("../includes/footer.php"); ?>
