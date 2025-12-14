<?php
// Include database connection
require_once __DIR__ . "/admin/config/db.php";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Insert data into the database
    $sql = "INSERT INTO contact_messages (name, email, phone, message) 
            VALUES ('$name', '$email', '$phone', '$message')";
    
    if ($conn->query($sql) === TRUE) {
        header('Location: thankyou.php');
    } else {
        // Show error message
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us</title>

  <!-- Bootstrap CSS +Font Awesome+Bootstrap icon+Google Fonts-->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
</head>
<body class="bg-dark text-white" style="font-family: 'Poppins', sans-serif; margin:0;">

  <!-- Background + overlay wrapper -->
  <div style="position: relative; background: url('https://static.vecteezy.com/system/resources/thumbnails/039/566/372/small_2x/ai-generated-a-motorbike-driver-navigating-through-the-rain-on-a-densely-tree-lined-road-the-shimmering-raindrops-and-lush-foliage-creating-a-captivating-ambiance-of-nature-s-embrace-photo.jpeg') no-repeat center center / cover; min-height: 100vh;">

    <!-- Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-75"></div>

    <?php require("navbar.php"); ?>

    <!-- Contact Section -->
    <div class="container position-relative z-1 pt-5 pb-0 mb-0" style="margin-top: 30px;">
      <div class="text-center mb-5">
        <h2 class="fw-bold">Contact Us</h2>
      </div>

      <div class="row">
        <!-- Contact Info -->
        <div class="col-lg-6 mb-4">
          <div class="d-flex align-items-start mb-4">
            <i class="fas fa-map-marker-alt bg-info text-white p-2 rounded-circle me-3 fs-4"></i>
            <div>
              <h5 class="text-info mb-1">Address</h5>
              <p class="mb-0">Birulia, Nandigram,<br />Purba Medinipur, West Bengal - 721650</p>
            </div>
          </div>
          <div class="d-flex align-items-start mb-4">
            <i class="fas fa-phone-alt bg-info text-white p-2 rounded-circle me-3 fs-4"></i>
            <div>
              <h5 class="text-info mb-1">Phone</h5>
              <p class="mb-0">+91 9883xxxxxx</p>
            </div>
          </div>
          <div class="d-flex align-items-start mb-4">
            <i class="fas fa-envelope bg-info text-white p-2 rounded-circle me-3 fs-4"></i>
            <div>
              <h5 class="text-info mb-1">Email</h5>
              <p class="mb-0">breezebike69@gmail.com</p>
            </div>
          </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-6">
          <div class="bg-white p-4 rounded shadow-sm text-dark">
            <h4 class="fw-bold text-info mb-4">Send Message</h4>
            <form action="#" method="post">
              <input type="text" class="form-control border-0 border-bottom mb-3" name="name" placeholder="Full Name" required />
              <input type="email" class="form-control border-0 border-bottom mb-3" name="email" placeholder="Email" required />
              <input type="tel" class="form-control border-0 border-bottom mb-3" name="phone" placeholder="Mobile Number" required />
              <textarea class="form-control border-0 border-bottom mb-3" name="message" rows="4" placeholder="Type your Message..." required></textarea>
              <button type="submit" class="btn btn-info w-100 text-white">Send</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php require("footer.php"); ?>
  
</body>
</html>
