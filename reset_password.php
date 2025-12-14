<?php
require_once __DIR__ . "/admin/config/db.php";

date_default_timezone_set('UTC'); // Set consistent timezone

$token = $_GET['token'] ?? '';
$valid = false;
$message = '';
$errors = [];

if ($token) {
    // Validate token and expiry using UTC_TIMESTAMP()
    $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_token_expiry > UTC_TIMESTAMP()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $valid = true;
        $user = $result->fetch_assoc();
        $email = $user['email'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newPassword = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            // Basic validation
            if (strlen($newPassword) < 6) {
                $errors[] = "Password must be at least 6 characters.";
            }
            if ($newPassword !== $confirmPassword) {
                $errors[] = "Passwords do not match.";
            }

            if (empty($errors)) {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                // Update password and clear reset token
                $stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE email = ?");
                $stmt->bind_param("ss", $hashedPassword, $email);
                $stmt->execute();

                // Redirect to profile.php after successful reset
                header("Location: profile.php");
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reset Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <style>
    body {
      background: #f0f8ff;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .reset-card {
      background: white;
      padding: 2rem 2.5rem;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
      width: 100%;
      max-width: 420px;
    }
    h2 {
      font-weight: 700;
      color: #4e54c8;
      text-align: center;
      margin-bottom: 1.5rem;
    }
    .btn-primary {
      background: #4e54c8;
      border: none;
    }
    .btn-primary:hover {
      background: #3b3fb2;
    }
    .input-group-text {
      background: #f5f6fa;
      border: 1px solid #ced4da;
    }
  </style>
</head>
<body>
  <div class="reset-card shadow-sm">
    <h2>Reset Password</h2>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if (!$valid): ?>
      <div class="alert alert-danger text-center">
        Invalid or expired token.
      </div>
    <?php endif; ?>

    <?php if ($valid): ?>
      <form method="POST" novalidate>
        <div class="mb-3 position-relative">
          <label for="password" class="form-label">New Password</label>
          <div class="input-group">
            <input
              type="password"
              class="form-control"
              id="password"
              name="password"
              required
              minlength="6"
              placeholder="Enter new password"
              autocomplete="new-password"
            >
            <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword('password', this)" aria-label="Toggle password visibility">
              <i class="bi bi-eye"></i>
            </span>
          </div>
        </div>
        <div class="mb-3 position-relative">
          <label for="confirm_password" class="form-label">Confirm New Password</label>
          <div class="input-group">
            <input
              type="password"
              class="form-control"
              id="confirm_password"
              name="confirm_password"
              required
              minlength="6"
              placeholder="Confirm new password"
              autocomplete="new-password"
            >
            <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword('confirm_password', this)" aria-label="Toggle password visibility">
              <i class="bi bi-eye"></i>
            </span>
          </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">Reset Password</button>
      </form>
    <?php endif; ?>
  </div>

<script>
  function togglePassword(fieldId, iconSpan) {
    const input = document.getElementById(fieldId);
    const icon = iconSpan.querySelector('i');
    if (input.type === "password") {
      input.type = "text";
      icon.classList.remove('bi-eye');
      icon.classList.add('bi-eye-slash');
    } else {
      input.type = "password";
      icon.classList.remove('bi-eye-slash');
      icon.classList.add('bi-eye');
    }
  }
</script>
</body>
</html>
