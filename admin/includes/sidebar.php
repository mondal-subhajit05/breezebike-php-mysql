<?php
$current = basename($_SERVER['SCRIPT_NAME']); // Get current filename
?>

<div class="sidebar">
  <ul class="nav flex-column">
    <li class="nav-item">
      <a href="/BreezeBike/admin/dashboard.php"
         class="nav-link <?php echo $current === 'dashboard.php' ? 'active' : ''; ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
    </li>
    <li class="nav-item">
      <a href="/BreezeBike/admin/cities/city_list.php"
         class="nav-link <?php echo $current === 'city_list.php' ? 'active' : ''; ?>">
        <i class="bi bi-geo-alt"></i> Cities
      </a>
    </li>
    <li class="nav-item">
      <a href="/BreezeBike/admin/bikes/bike_list.php"
         class="nav-link <?php echo $current === 'bike_list.php' ? 'active' : ''; ?>">
        <i class="bi bi-bicycle"></i> Bikes
      </a>
    </li>
    <li class="nav-item">
      <a href="/BreezeBike/admin/users/user_list.php"
         class="nav-link <?php echo $current === 'user_list.php' ? 'active' : ''; ?>">
        <i class="bi bi-people"></i> Users
      </a>
    </li>
    <li class="nav-item">
      <a href="/BreezeBike/admin/booking/booking_status.php"
         class="nav-link <?php echo $current === 'booking_status.php' ? 'active' : ''; ?>">
        <i class="bi bi-journal-check"></i> Bookings
      </a>
    </li>
    <li class="nav-item">
      <a href="/BreezeBike/admin/users/user_query.php"
         class="nav-link <?php echo $current === 'user_query.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-envelope-open"></i> User Query
      </a>
    </li>
    <li class="nav-item">
      <a href="/BreezeBike/admin/settings/password_settings.php"
         class="nav-link <?php echo $current === 'password_settings.php' ? 'active' : ''; ?>">
        <i class="bi bi-key"></i> Change Password
      </a>
    </li>
    <li class="nav-item">
      <a href="/BreezeBike/admin/logout.php" class="nav-link text-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </li>
  </ul>
</div>

<!-- Start of Content Wrapper -->
<div class="content">
