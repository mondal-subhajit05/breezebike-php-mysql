<?php
// Include the database connection file
require_once __DIR__ . "/admin/config/db.php";

// Initialize a variable to store the message
$message = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get email from the form input and sanitize it
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // Validate the email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format";
    } else {
        // Use prepared statements to check if email already exists in the database
        $query = "SELECT * FROM subscribers WHERE email = ?";
        if ($stmt = mysqli_prepare($conn, $query)) {
            mysqli_stmt_bind_param($stmt, "s", $email); // "s" means string
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) > 0) {
                $message = "This email is already subscribed.";
            } else {
                // Use prepared statements to insert the email into the database
                $query = "INSERT INTO subscribers (email) VALUES (?)";
                if ($stmt = mysqli_prepare($conn, $query)) {
                    mysqli_stmt_bind_param($stmt, "s", $email); // "s" means string
                    if (mysqli_stmt_execute($stmt)) {
                        $message = "Subscription successful!";
                    } else {
                        $message = "Failed to subscribe. Please try again later.";
                    }
                } else {
                    $message = "Failed to prepare query.";
                }
            }
        } else {
            $message = "Failed to prepare query.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BreezeBike</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    html, body {
      height: 100%;
      padding-top: 25px;
      margin: 0;
      display: flex;
      gap: 20px;
      flex-direction: column;
    }
  </style>
</head>
<body>

<!-- Footer -->
<footer class="bg-dark text-white w-100 py-0 text-center text-md-start">
  <div class="container">
    <div class="row" style="padding-top: 20px;">
      <!-- Company Info -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold">BreezeBike</h5>
        <p>Fast, affordable, and reliable bike rentals at your fingertips.</p>
      </div>
      <!-- Social Media -->
      <div class="col-md-4 mb-4">
        <h5 class="text-uppercase fw-bold">Follow Us</h5>
        <div class="d-flex justify-content-center justify-content-md-start gap-3 mt-3">
          <a href="https://www.whatsapp.com/" class="text-white"><i class="fab fa-whatsapp fa-lg"></i></a>
          <a href="https://www.facebook.com/" class="text-white"><i class="fab fa-facebook-f fa-lg"></i></a>
          <a href="https://www.instagram.com/" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
          <a href="https://www.twitter.com/" class="text-white"><i class="fab fa-twitter fa-lg"></i></a>
        </div>
      </div>
      <!-- Email Subscription -->
      <div class="col-md-4 mb-4">
        <h5 class="text-uppercase fw-bold">Subscribe</h5>
        <form action="" method="POST" class="mt-3">
          <div class="d-flex">
            <input type="email" name="email" class="form-control w-100" placeholder="Enter your email" required
                   style="border-radius: 5px 0 0 5px;">
            <button class="btn btn-warning w-50" type="submit"
                    style="border-radius: 0 5px 5px 0; white-space: nowrap;">
              Subscribe
            </button>
          </div>
        </form>
      </div>
    </div>
    <hr class="my-4 border-light">
    <!-- Copyright -->
    <div class="text-center small">
      &copy; 2025 BreezeBike. All Rights Reserved.
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php if ($message != ""): ?>
<script type="text/javascript">
    alert("<?php echo $message; ?>");
</script>
<?php endif; ?>

</body>
</html>
