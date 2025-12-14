<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../index.php"); 
    exit; 
}
require_once("../config/db.php");

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit;
}

$id = intval($_GET['id']);
$message = "";
$alertClass = "";

// Perform deletion
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $message = "🗑️ User deleted successfully!";
    $alertClass = "alert-success";
} else {
    $message = "❌ Error deleting user: " . $conn->error;
    $alertClass = "alert-danger";
}

// Include header and sidebar after deletion logic
include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="container py-4">
  <div class="card shadow-lg rounded-4">
    <div class="card-header bg-dark text-white text-center fw-bold">
      <i class="fa-solid fa-user-xmark"></i> Delete User
    </div>
    <div class="card-body text-center">
      <?php if (!empty($message)) : ?>
        <div class="alert <?= $alertClass; ?> fw-bold">
          <?= $message; ?>
        </div>
      <?php endif; ?>
      <a href="user_list.php" class="btn btn-primary fw-bold mt-2">
        <i class="fa-solid fa-arrow-left"></i> Back to Users
      </a>
    </div>
    <div class="card-footer text-muted text-center">
      &copy; <?= date("Y"); ?> BreezeBike
    </div>
  </div>
</div>

<?php include("../includes/footer.php"); ?>
