<?php
require_once __DIR__ . "/admin/config/db.php";

date_default_timezone_set('UTC'); // Set consistent timezone

$feedback = ''; // For success or error messages

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    // Check if user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $token = bin2hex(random_bytes(32));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Update token and expiry in users table
        $stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE email = ?");
        $stmt->bind_param("sss", $token, $expiry, $email);
        
        if (!$stmt->execute()) {
            die("Failed to update reset token: " . $stmt->error);
        }
        $resetLink = "http://localhost/breezebike/reset_password.php?token=$token";

        // Email setup
        $subject = "Password Reset Request";
        $message = "
            <html>
            <body>
                <p>Click the link below to reset your password:</p>
                <p><a href='$resetLink'>$resetLink</a></p>
                <p>This link will expire in 1 hour.</p>
            </body>
            </html>";
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        $headers .= "From: no-reply@yourdomain.com";

        if (mail($email, $subject, $message, $headers)) {
                $feedback = '<div class="alert alert-success">Password reset link sent to <strong>' . htmlspecialchars($email) . '</strong>.</div>';

        } else {
            $feedback = '<div class="alert alert-danger">Failed to send reset email.</div>';
        }

    } else {
        $feedback = '<div class="alert alert-warning">Email address not found.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Forgot Password</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      background-color: #f0f8ff;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .container {
      background-color: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      width: 100%;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="text-center mb-4">Forgot Password</h2>

    <!-- Feedback message -->
    <?php if (!empty($feedback)) echo $feedback; ?>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
      <!-- Email Field -->
      <div class="mb-3">
        <label for="email" class="form-label">Enter your email address</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="example@example.com" required>
      </div>

      <!-- Submit Button -->
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary">Send Reset Link</button>
      </div>

      <!-- Back to Login -->
      <div class="mt-3 text-center">
        <a href="profile.php" class="text-muted">Back to Login</a>
      </div>
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
