<?php
session_start();
include("../config/db.php");
include("../includes/function.php");
if (!isset($_SESSION['admin'])) { header("Location:../index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $old = md5($_POST['old_password']);
    $new = md5($_POST['new_password']);

    $check = $conn->query("SELECT * FROM admin WHERE username='{$_SESSION['admin']}' AND password='$old'");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE admin SET password='$new' WHERE username='{$_SESSION['admin']}'");
        $msg = "Password updated successfully!";
    } else {
        $error = "Old password is incorrect!";
    }
}
?>
<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <!-- Card -->
      <div class="card shadow-lg border-0">

        <!-- Card Header -->
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
          <h5 class="mb-0 fw-semibold">
            <i class="bi bi-key-fill me-2"></i>Change Password
          </h5>
          <a href="../index.php" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left"></i> Back
          </a>
        </div>

        <!-- Card Body -->
        <div class="card-body">

          <!-- Success Message -->
          <?php if(isset($msg)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <?= $msg ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          <?php endif; ?>

          <!-- Error Message -->
          <?php if(isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <?= $error ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          <?php endif; ?>

          <!-- Form -->
          <form method="POST" class="mt-3">
            <div class="mb-4">
              <label class="form-label fw-semibold">Old Password</label>
              <div class="input-group input-group-lg">
                <input type="password" id="old_password" name="old_password" class="form-control" required>
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('old_password', this)">
                  <i class="bi bi-eye-fill"></i>
                </button>
              </div>
            </div>
           <div class="mb-4">
            <label class="form-label fw-semibold">New Password</label>
            <div class="input-group input-group-lg">
              <input type="password" id="new_password" name="new_password" class="form-control" required>
              <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password', this)">
                <i class="bi bi-eye-fill"></i>
              </button>
            </div>
          </div>
            <!-- Buttons -->
            <div class="d-flex justify-content-end gap-2">
              <button type="submit" class="btn btn-warning btn-lg">
                <i class="bi bi-save2 me-1"></i>Update
              </button>
              <a href="../index.php" class="btn btn-outline-secondary btn-lg">
                Cancel
              </a>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- Bootstrap JS for dismissible alerts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Show/Hide Password Logic -->
<script>
  function togglePassword(fieldId, iconSpan) {
    const input = document.getElementById(fieldId);
    const icon = iconSpan.querySelector('i');
    if (input.type === "password") {
      input.type = "text";
      icon.classList.replace('bi-eye-fill', 'bi-eye-slash-fill');
    } else {
      input.type = "password";
      icon.classList.replace('bi-eye-slash-fill', 'bi-eye-fill');
    }
  }
</script>
<?php include("../includes/footer.php"); ?>
