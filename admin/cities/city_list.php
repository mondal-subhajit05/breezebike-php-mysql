<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../index.php"); exit; }
require_once("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");

$res = $conn->query("SELECT * FROM cities ORDER BY id DESC");
$basePath = "../assets/images/cities/";
?>

<div class="container py-4">
  <div class="card shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
      <h4 class="mb-0"><i class="fa-solid fa-city me-2"></i>Cities</h4>
      <a href="add_city.php" class="btn btn-primary">
        <i class="fa-solid fa-plus-circle me-1"></i>Add City
      </a>
    </div>

    <div class="card-body">
      <?php if (isset($_GET['added']) || isset($_GET['updated']) || isset($_GET['deleted'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?php
            if (isset($_GET['added']))   echo "City added successfully.";
            if (isset($_GET['updated'])) echo "City updated successfully.";
            if (isset($_GET['deleted'])) echo "City deleted successfully.";
          ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <div class="table-responsive mt-3 shadow-sm">
        <table class="table table-hover table-bordered align-middle text-center">
          <thead class="table-dark text-white">
            <tr>
              <th><i class="fa-solid fa-hashtag me-1"></i>ID</th>
              <th><i class="fa-solid fa-image me-1"></i>Image</th>
              <th><i class="fa-solid fa-city me-1"></i>City Name</th>
              <th style="width:180px;"><i class="fa-solid fa-gear me-1"></i>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($res->num_rows > 0): ?>
              <?php while($row = $res->fetch_assoc()): ?>
                <tr>
                  <td><?= $row['id'] ?></td>
                  <td>
                    <?php if (!empty($row['city_image'])): ?>
                      <img src="<?= $basePath . htmlspecialchars($row['city_image']) ?>" alt="City" class="img-thumbnail" style="width:80px; height:50px; object-fit:cover;">
                    <?php else: ?>
                      <span class="text-muted">No Image</span>
                    <?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars($row['city_name']) ?></td>
                  <td class="d-flex gap-2 justify-content-center">
                    <a href="edit_city.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                      <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>
                    <a href="delete_city.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" 
                       onclick="return confirm('Delete this city? This will also remove related bikes.');" title="Delete">
                      <i class="fa-solid fa-trash"></i> Delete
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="text-muted">No cities found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include("../includes/footer.php"); ?>
