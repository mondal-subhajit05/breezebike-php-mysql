<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../index.php"); 
    exit; 
}

require_once("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");

$res = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<div class="container py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
      <h4 class="mb-0"><i class="fa-solid fa-users me-2"></i>Registered Users</h4>
      <a href="../../profile.php" class="btn btn-primary">
        <i class="fa-solid fa-plus-circle me-1"></i>Add User
      </a>
    </div>
    <div class="card-body">

      <?php if (isset($_GET['added']) || isset($_GET['updated']) || isset($_GET['deleted'])): ?>
        <div class="alert alert-success">
          <?php
            if(isset($_GET['added'])) echo "User added successfully.";
            elseif(isset($_GET['updated'])) echo "User updated successfully.";
            elseif(isset($_GET['deleted'])) echo "User deleted successfully.";
          ?>
        </div>
      <?php endif; ?>

      <div class="table-responsive mt-3 shadow-sm">
        <table class="table table-hover table-bordered align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th><i class="fa-solid fa-hashtag me-1"></i>ID</th>
              <th><i class="fa-solid fa-user"></i> Name</th>
              <th><i class="fa-solid fa-envelope"></i> Email</th>
              <th><i class="fa-solid fa-phone"></i> Mobile</th>
              <th><i class="fa-solid fa-clock"></i> Register Time</th>
              <th><i class="fa-solid fa-gear"></i> Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($res->num_rows > 0): ?>
              <?php while ($row = $res->fetch_assoc()): ?>
                <tr>
                  <td><?= $row['id'] ?></td>
                  <td><?= htmlspecialchars($row['name']) ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><?= htmlspecialchars($row['mobile']) ?></td> <!-- show phone -->
                  <td><?= $row['created_at'] ?></td>
                  <td class="d-flex justify-content-center gap-2">
                    <a href="update_user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning">
                      <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>
                    <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('Are you sure you want to delete this user?')">
                      <i class="fa-solid fa-trash"></i> Delete
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-muted">No users found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include("../includes/footer.php"); ?>
