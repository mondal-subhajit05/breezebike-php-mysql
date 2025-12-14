<?php
session_start();
// If user is already logged in, redirect to main.php
if (isset($_SESSION['user_id'])) {
    header("Location: main.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login / Signup</title>

  <!-- Bootstrap CSS + Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body style="background: linear-gradient(135deg, #a09e9f, #454444);">

  <!-- Navigation Bar -->
  <?php require("navbar.php"); ?>

  <!-- Auth Form Container -->
  <div class="d-flex justify-content-center align-items-center mt-5" style="min-height: 600px;">
    <div class="d-flex rounded shadow-lg overflow-hidden w-100" style="max-width: 850px; height: 550px;">
      
      <!-- Left Panel (Image + Quote) -->
      <div class="text-white d-flex justify-content-center align-items-center p-4 w-50" style="background: url('image/profile_bg.png') center center / cover no-repeat;">
        <h2 class="fs-5 text-center px-3">Gear up, lean in, let the road become your rhythm.</h2>
      </div>

      <!-- Right Panel (Forms) -->
      <div class="bg-dark text-light p-4 w-50">
        
        <!-- Tabs (Sign In / Sign Up) -->
         <ul class="nav nav-tabs border-0 justify-content-end mb-3">
          <li class="nav-item">
            <button class="nav-link active fw-bold border-0 border-2 border-info" data-bs-toggle="tab" data-bs-target="#login" type="button">Sign In</button>
          </li>
          <li class="nav-item">
            <button class="nav-link fw-bold border-0" data-bs-toggle="tab" data-bs-target="#signup" type="button">Sign Up</button>
          </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
          
          <!-- Login Form -->
          <div class="tab-pane fade show active" id="login" role="tabpanel">
            <form action="/BreezeBike/admin/users/signin_user.php" method="POST">
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control bg-transparent border-0 border-bottom text-light" placeholder="Enter email" required>
              </div>
              <div class="mb-3 position-relative">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="loginPassword" class="form-control bg-transparent border-0 border-bottom text-light pe-5" placeholder="Enter password" required>
                <span id="toggleLoginPassword" style="position:absolute; right:10px; top:38px; cursor:pointer; color:#0dcaf0;">
                  <i class="fa-solid fa-eye"></i>
                </span>
              </div>

              <div class="form-check mt-3 d-flex justify-content-between">
                <div>
                <input type="checkbox" class="form-check-input" id="rememberLogin">
                <label class="form-check-label" for="rememberLogin">Remember me</label>
                </div>
                <a href="forgot_password.php" class="text-decoration-none small">Forgot Password?</a>
              </div>
              <button type="submit" class="btn rounded-pill fw-bold text-white mt-3 bg-info">Sign In</button>
              <div class="small text-secondary mt-2">Don't have an account? Click Sign Up above.</div>
            </form>
          </div>

          <!-- Signup Form -->
          <div class="tab-pane fade" id="signup" role="tabpanel">
            <form action="/BreezeBike/admin/users/signup_user.php" method="POST" id="signupForm">
              <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control bg-transparent border-0 border-bottom text-light" placeholder="Enter your full name" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control bg-transparent border-0 border-bottom text-light" placeholder="Your email goes here" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Mobile Number</label>
                <input type="tel" name="mobile" class="form-control bg-transparent border-0 border-bottom text-light" placeholder="Enter your mobile number" required pattern="[0-9]{10}">
              </div>
              <div class="mb-3 position-relative">
  <label class="form-label">Password</label>
  <input type="password" name="password" id="signupPassword" class="form-control bg-transparent border-0 border-bottom text-light pe-5" placeholder="Create a password" required>
  <span id="toggleSignupPassword" style="position:absolute; right:10px; top:38px; cursor:pointer; color:#0dcaf0;">
    <i class="fa-solid fa-eye"></i>
  </span>
  <div id="passwordHelp" class="form-text text-warning"></div>
</div>

              <div class="form-check mt-3">
                <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                <label class="form-check-label" for="agreeTerms">
                  I agree all statements in <a href="terms.php" class="text-info">terms of service</a>
                </label>
              </div>
              <button type="submit" class="btn rounded-pill fw-bold text-white mt-3 bg-info">Sign Up</button>
            </form>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <?php require("footer.php"); ?>

  <!-- Bootstrap JS (Required for Tabs) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
document.addEventListener("DOMContentLoaded", function () {
  // Get query parameter from URL
  const urlParams = new URLSearchParams(window.location.search);
  const action = urlParams.get("action");

  if (action === "signup") {
    // Switch to Sign Up tab
    const signupTab = document.querySelector('[data-bs-target="#signup"]');
    const signupTabContent = new bootstrap.Tab(signupTab);
    signupTabContent.show();
  } else {
    // Default: stay on Sign In
    const loginTab = document.querySelector('[data-bs-target="#login"]');
    const loginTabContent = new bootstrap.Tab(loginTab);
    loginTabContent.show();
  }

  // Password validation for signup form
  const signupForm = document.getElementById('signupForm');
  const passwordInput = document.getElementById('signupPassword');
  const passwordHelp = document.getElementById('passwordHelp');

  signupForm.addEventListener('submit', function (e) {
    const password = passwordInput.value;
    // Regex for password validation
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

    if (!passwordRegex.test(password)) {
      e.preventDefault();
      passwordHelp.textContent = "Password must be at least 8 characters and include uppercase, lowercase, number, and special character.";
      passwordInput.focus();
    } else {
      passwordHelp.textContent = ""; // Clear message if valid
      
      // Clear saved data on form submit (after validation passes)
      const signupFields = ['name', 'email', 'mobile', 'password'];
      signupFields.forEach(field => {
        localStorage.removeItem('signup_' + field);
      });
    }
  });

  // --- Auto-save signup form data in localStorage ---
  const signupFields = ['name', 'email', 'mobile', 'password'];

  // Load saved data from localStorage on page load
  signupFields.forEach(field => {
    const savedValue = localStorage.getItem('signup_' + field);
    if (savedValue) {
      const input = signupForm.querySelector(`[name=${field}]`);
      if (input) input.value = savedValue;
    }
  });

  // Save data on input event
  signupFields.forEach(field => {
    const input = signupForm.querySelector(`[name=${field}]`);
    if (input) {
      input.addEventListener('input', function () {
        localStorage.setItem('signup_' + field, input.value);
      });
    }
  });

});
// Toggle password visibility for signup
const toggleSignupPassword = document.getElementById('toggleSignupPassword');
const signupPassword = document.getElementById('signupPassword');

toggleSignupPassword.addEventListener('click', () => {
  if (signupPassword.type === 'password') {
    signupPassword.type = 'text';
    toggleSignupPassword.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
  } else {
    signupPassword.type = 'password';
    toggleSignupPassword.innerHTML = '<i class="fa-solid fa-eye"></i>';
  }
});

// Toggle password visibility for login
const toggleLoginPassword = document.getElementById('toggleLoginPassword');
const loginPassword = document.getElementById('loginPassword');

toggleLoginPassword.addEventListener('click', () => {
  if (loginPassword.type === 'password') {
    loginPassword.type = 'text';
    toggleLoginPassword.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
  } else {
    loginPassword.type = 'password';
    toggleLoginPassword.innerHTML = '<i class="fa-solid fa-eye"></i>';
  }
});
</script>

</body>
</html>
