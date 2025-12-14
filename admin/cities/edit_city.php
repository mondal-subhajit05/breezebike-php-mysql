<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

require_once("../config/db.php");
require_once("../includes/function.php");

if (!isset($_GET['id'])) {
    header("Location: city_list.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM cities WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$city = $stmt->get_result()->fetch_assoc();
if (!$city) {
    header("Location: city_list.php");
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['city_name']);
    $currentImg = $city['city_image'];

    // if "remove" checkbox is ticked
    $remove = isset($_POST['remove_image']);
    $newImg = $currentImg;

    if ($remove) {
        delete_image_if_exists(__DIR__ . '/../assets/images/cities', $currentImg);
        $newImg = null;
    }

    if (!empty($_FILES['city_image']['name'])) {
        $imgErr = null;
        $filename = upload_image('city_image', __DIR__ . '/../assets/images/cities', $imgErr);
        if ($filename === false) {
            $error = $imgErr;
        } else {
            // replace: delete old image if exists
            if ($currentImg) {
                delete_image_if_exists(__DIR__ . '/../assets/images/cities', $currentImg);
            }
            $newImg = $filename;
        }
    }

    if (!$error) {
        $stmt2 = $conn->prepare("UPDATE cities SET city_name=?, city_image=? WHERE id=?");
        $stmt2->bind_param("ssi", $name, $newImg, $id);
        if ($stmt2->execute()) {
            header("Location: city_list.php?updated=1"); // ✅ redirect BEFORE HTML
            exit;
        } else {
            $error = "DB Error: " . $conn->error;
        }
    }
}

// ✅ include header + sidebar only AFTER all PHP logic above
include("../includes/header.php");
include("../includes/sidebar.php");
?>
<div class="container py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
      <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit City</h4>
      <a href="city_list.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
    <div class="card-body">
      <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6">
          <label class="form-label">City Name</label>
          <input type="text" name="city_name" value="<?= htmlspecialchars($city['city_name']) ?>" class="form-control form-control-lg" required>
        </div>

        <div class="col-md-6">
          <label class="form-label d-block">Current Image</label>
          <?php if($city['city_image']): ?>
            <img src="../assets/images/cities/<?= htmlspecialchars($city['city_image']) ?>" class="img-thumbnail mb-2" style="max-width:120px;">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remove_image" id="removeImg">
              <label class="form-check-label" for="removeImg">Remove current image</label>
            </div>
          <?php else: ?>
            <span class="text-muted">No image</span>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label class="form-label">Replace Image (optional)</label>
          <input type="file" name="city_image" class="form-control" accept="image/*">
        </div>

        <div class="col-12 d-flex justify-content-end gap-2">
          <button class="btn btn-primary btn-lg"><i class="bi bi-save me-1"></i> Update City</button>
          <a href="city_list.php" class="btn btn-outline-secondary btn-lg">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include("../includes/footer.php"); ?>
