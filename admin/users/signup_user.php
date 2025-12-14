<?php
session_start();
require("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $mobile   = trim($_POST['mobile']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "
        <html>
        <head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head>
        <body>
            <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Email Format!',
                    showConfirmButton: false,
                    timer: 1800
                }).then(() => {
                    window.location.href='../../profile.php';
                });
            </script>
        </body>
        </html>";
        exit;
    }

    // Check for duplicate email
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "
        <html>
        <head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head>
        <body>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Email already exists!',
                    showConfirmButton: false,
                    timer: 1800
                }).then(() => {
                    window.location.href='../../profile.php';
                });
            </script>
        </body>
        </html>";
        exit;
    }

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (name, email, mobile, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $mobile, $password);

    if ($stmt->execute()) {
        $user_id = $stmt->insert_id;

        //Set session variables after successful registration
        $_SESSION['user_id'] = $user_id;
        $_SESSION['name']    = $name;

        echo "
        <html>
        <head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head>
        <body>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Registration Successful!',
                    text: 'Redirecting...',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href='../../main.php?signup=success';
                });
            </script>
        </body>
        </html>";
        exit;
    } else {
        echo "
        <html>
        <head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head>
        <body>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Database Error!',
                    text: 'Please try again later.',
                    showConfirmButton: false,
                    timer: 1800
                }).then(() => {
                    window.location.href='../../profile.php';
                });
            </script>
        </body>
        </html>";
        exit;
    }
}
?>
