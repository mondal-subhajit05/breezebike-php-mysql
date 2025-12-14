<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-warning fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="main.php">
      <img src="/breezebike/image/logo.png" alt="BreezeBike Logo" style="height: 35px; border-radius: 50%;">
      <span style="font-weight: 700; font-size: 1.5rem;">
        <span style="color: #000;">Breeze</span><span style="color: #02b15a; font-style: italic;">Bike</span>
      </span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto d-flex align-items-center gap-3">

        <!-- Home link always visible -->
        <li class="nav-item">
          <a class="nav-link <?php if ($currentPage == 'main.php') { echo 'active fw-bold'; } ?>" href="main.php">Home</a>
        </li>

        <!-- Show About and Why Us only on main.php -->
        <?php if (!in_array($currentPage, ['contact.php', 'city.php', 'cart.php'])): ?>
          <li class="nav-item">
            <a class="nav-link <?php if (str_contains($_SERVER['REQUEST_URI'], '#about')) { echo 'active fw-bold'; } ?>" href="#about">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php if (str_contains($_SERVER['REQUEST_URI'], '#why')) { echo 'active fw-bold'; } ?>" href="#why">Why Us</a>
          </li>
        <?php endif; ?>

        <!-- Contact link always visible -->
        <li class="nav-item">
          <a class="nav-link <?php if ($currentPage == 'contact.php') { echo 'active fw-bold'; } ?>" href="contact.php">Contact</a>
        </li>

        <!-- Book Your Ride button -->
        <li class="nav-item">
          <?php
          $bookLink = isset($_SESSION['name']) ? 'city.php' : 'profile.php?action=login';
          ?>
          <a class="btn btn-outline-light <?php if ($currentPage == 'card.php') { echo 'active'; } ?>" href="<?php echo $bookLink; ?>">Book Your Ride</a>
        </li>

        <!-- Cart button, visible only if logged in -->
        <?php if (isset($_SESSION['name'])): ?>
          <li class="nav-item">
            <a class="btn btn-outline-light <?php if ($currentPage == 'cart.php') { echo 'active fw-bold'; } ?>" href="cart.php">Cart</a>
          </li>
        <?php endif; ?>

        <!-- User Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center <?php if ($currentPage == 'profile.php') { echo 'active fw-bold'; } ?>" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-user fa-lg me-2"></i>
            <?php if (isset($_SESSION['name'])): ?>
              <span class="d-none d-lg-inline text-dark fw-bold"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
            <?php endif; ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <?php if (isset($_SESSION['name'])): ?>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="profile.php?action=login">Login</a></li>
              <li><a class="dropdown-item" href="profile.php?action=signup">Sign Up</a></li>
            <?php endif; ?>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
