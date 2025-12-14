<?php
session_start();
require("../config/db.php");  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid email format!',
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
                    window.location.href='../../profile.php';
                });
            </script>
        </body>
        </html>";
        exit;
    }

    //Prepare and execute query
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $row = $res->fetch_assoc();

        //Check password
        if (password_verify($password, $row['password'])) {
            // Set session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name']    = $row['name'];

            //Success Alert
            echo "
            <html>
            <head>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            </head>
            <body>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Login successful!',
                        text: 'Redirecting...',
                        showConfirmButton: false,
                        timer: 1000
                    }).then(() => {
                        window.location.href='../../main.php?login=success';
                    });
                </script>
            </body>
            </html>";
            exit;
        } else {
            //  Incorrect password
            echo "
            <html>
            <head>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            </head>
            <body>
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Incorrect password!',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        window.location.href='../../profile.php';
                    });
                </script>
            </body>
            </html>";
            exit;
        }
    } else {
        //  No user found
        echo "
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'info',
                    title: 'No user found with this email!',
                    showConfirmButton: false,
                    timer: 2000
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
