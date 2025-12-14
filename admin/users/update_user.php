<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}

require_once("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");

// Fetch user by ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if (!$user) {
        echo "<script>alert('User not found!'); window.location.href='user_list.php';</script>";
        exit;
    }
}

// Update user
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id     = intval($_POST['id']);
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $mobile = trim($_POST['mobile']); // matches input name

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, mobile=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $mobile, $id); // use $mobile here

    if ($stmt->execute()) {
        echo "<script>('User updated successfully!'); window.location.href='user_list.php?updated=1';</script>";
    } else {
        echo "<script>alert('Error updating user.');</script>";
    }
}
?>

<div class="container py-4">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header bg-warning text-dark fw-bold rounded-top-4">
      <i class="fa-solid fa-pen-to-square me-2"></i> Update User
    </div>
    <div class="card-body">
      <form method="POST">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">

        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Mobile</label>
          <input type="text" name="mobile" class="form-control" value="<?= htmlspecialchars($user['mobile']) ?>" required>
        </div>

        <div class="d-flex justify-content-between">
          <a href="user_list.php" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back
          </a>
          <button type="submit" class="btn btn-warning fw-bold">
            <i class="fa-solid fa-save"></i> Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include("../includes/footer.php"); ?>
