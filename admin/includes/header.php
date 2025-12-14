<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>BreezeBike Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="/assets/css/style.css">

  <style>
    body {
      background-color: #f8f9fa;
    }

    .layout {
      display: flex;
      min-height: 100vh;
    }

    .sidebar {
      width: 240px;
      background-color: #212529;
      color: #fff;
      position: fixed;
      top: 56px;
      bottom: 0;
      left: 0;
      padding: 1rem 0.75rem;
    }

    .sidebar .nav-link {
      color: #adb5bd;
      font-weight: 500;
      padding: 0.75rem 1rem;
      border-radius: 0.375rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background-color: #495057;
      color: #fff;
    }

    .content {
      flex-grow: 1;
      margin-left: 240px;
      margin-top: 56px;
      padding: 2rem;
    }

    @media (max-width: 991px) {
      .sidebar {
        position: static;
        width: 100%;
        top: 0;
      }

      .content {
        margin-left: 0;
      }
    }

    .hover-zoom:hover {
      transform: scale(1.03);
      transition: 0.3s;
    }

    .topbar-brand {
      font-weight: bold;
      letter-spacing: 0.5px;
    }

    .btn-outline-success:hover {
      background-color: #28a745;
      color: #fff;
    }

    .btn-outline-danger:hover {
      background-color: #dc3545;
      color: #fff;
    }
  </style>
</head>
<body>

<!-- TOP NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container-fluid px-4">
    <a class="navbar-brand topbar-brand" href="/dashboard.php">
      <i class="bi bi-bicycle me-1"></i> BreezeBike Admin
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="adminNavbar">
      <ul class="navbar-nav d-flex align-items-center">
  <?php if (!empty($_SESSION['admin_logged_in'])): ?>
    <li class="nav-item">
      <span class="text-white fw-semibold">
        Welcome, <?= htmlspecialchars($_SESSION['username']); ?>
      </span>
    </li>
  <?php endif; ?>
</ul>
    </div>
  </div>
</nav>
