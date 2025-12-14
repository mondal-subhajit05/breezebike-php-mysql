<?php
include 'admin/config/db.php'; // DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['pickDate']) && !empty($_POST['dropDate'])) {
        $pickup = $_POST['pickDate']; // YYYY-MM-DD
        $drop   = $_POST['dropDate']; // YYYY-MM-DD

        // Insert into rides table
        $sql = "INSERT INTO rides (pickup_time, drop_time) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $pickup, $drop);

        if ($stmt->execute()) {
            // ✅ Redirect to card.php after storing
            header("Location: card.php?pickDate=$pickup&dropDate=$drop");
            exit();
        } else {
            $message = "<div class='alert alert-danger text-center'>❌ Error: " . $conn->error . "</div>";
        }

        $stmt->close();
    }
}
?>