<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Logout</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Logged out successfully!',
    showConfirmButton: false,
    timer: 1500,
    timerProgressBar: true
  }).then(() => {
    window.location.href = 'main.php';
  });
</script>
</body>
</html>
