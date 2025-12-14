<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . "/admin/config/db.php";

$userId = $_SESSION['user_id'];

// Get user's name
$user_stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
$user_stmt->bind_param("i", $userId);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_name = $user_result->num_rows > 0 ? $user_result->fetch_assoc()['name'] : 'User';

$message = "";
$alertType = "success";

// Retrieve flash message if set (after redirect)
if (isset($_SESSION['flash_message'])) {
    $message = $_SESSION['flash_message'];
    $alertType = $_SESSION['flash_alert'] ?? 'success';
    unset($_SESSION['flash_message'], $_SESSION['flash_alert']);
}

// Cancel booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking_id'])) {
    $bookingId = intval($_POST['cancel_booking_id']);

    $stmt = $conn->prepare("SELECT id FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $bookingId, $userId);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $cancel = $conn->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = ?");
        $cancel->bind_param("i", $bookingId);
        if ($cancel->execute()) {
            // $_SESSION['flash_message'] = "Booking cancelled successfully.";
            // $_SESSION['flash_alert'] = "success";
        } else {
            $_SESSION['flash_message'] = "Failed to cancel booking.";
            $_SESSION['flash_alert'] = "danger";
        }
    } else {
        $_SESSION['flash_message'] = "Invalid action.";
        $_SESSION['flash_alert'] = "danger";
    }

    // Redirect to avoid form resubmission and show flash message
    header("Location: cart.php");
    exit;
}

// Fetch bookings with bike image
$sql = "SELECT 
    bk.id, 
    bi.bike_name, 
    bi.bike_image, 
    c.city_name, 
    bk.start_date, 
    bk.end_date, 
    bk.total_price, 
    bk.payment_method, 
    bk.transaction_id, 
    bk.status
FROM bookings bk
LEFT JOIN bikes bi ON bk.bike_id = bi.id
LEFT JOIN cities c ON bk.city_id = c.id
WHERE bk.user_id = ?
ORDER BY bk.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$bookings = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Bookings | BreezeBike</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

    <style>
        .card:hover {
            box-shadow: 0 0.5rem 1rem rgb(0 0 0 / 0.15);
            transition: box-shadow 0.3s ease-in-out;
        }
        .bike-img {
            max-height: 180px;
            object-fit: cover;
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }
        .status-badge {
            font-weight: 600;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">

    <div class="mt-3  mb-4 text-center ">
        <h4>Welcome, <span class="text-success fw-bold"><?= htmlspecialchars($user_name) ?></span>!</h4>
        <p class="text-muted">Here are your current bookings</p>
    </div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-<?= htmlspecialchars($alertType) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($bookings->num_rows > 0): ?>
        <?php $onlyOne = $bookings->num_rows === 1; ?>
        <div class="row g-4 <?= $onlyOne ? 'justify-content-center' : 'row-cols-1 row-cols-md-2 row-cols-lg-3' ?>">
            <?php while ($row = $bookings->fetch_assoc()): ?>
                <div class="<?= $onlyOne ? 'col-md-6 col-lg-4' : 'col' ?>">
                    <div class="card h-100 shadow-sm rounded">

                        <?php 
                            $bikeImage = !empty($row['bike_image']) 
                                ? "admin/assets/images/bikes/" . htmlspecialchars($row['bike_image']) 
                                : "admin/assets/images/bikes/placeholder.jpg"; 
                        ?>
                        <img src="<?= $bikeImage ?>" alt="<?= htmlspecialchars($row['bike_name']) ?>" class="card-img-top bg-white w-100" style="height: 180px; object-fit: contain;">

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title fw-semibold"><?= htmlspecialchars($row['bike_name']) ?></h5>
                            <p class="text-muted mb-3 fst-italic"><?= htmlspecialchars($row['city_name']) ?></p>

                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><strong>Start Date:</strong></span> 
                                    <span><?= date('d M Y', strtotime($row['start_date'])) ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><strong>End Date:</strong></span> 
                                    <span><?= date('d M Y', strtotime($row['end_date'])) ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><strong>Total Price:</strong></span> 
                                    <span class="text-success fw-semibold">₹<?= number_format($row['total_price'], 2) ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><strong>Payment:</strong></span> 
                                    <span><?= htmlspecialchars($row['payment_method']) ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><strong>Transaction ID:</strong></span> 
                                    <span class="text-break"><?= htmlspecialchars($row['transaction_id']) ?></span>
                                </li>
                            </ul>

                            <?php
                                // Map statuses to Bootstrap badge colors
                                $statusColors = [
                                    'Pending'   => 'warning',
                                    'Confirmed' => 'success',
                                    'Cancelled' => 'danger',
                                    'Completed' => 'primary'
                                ];
                                $badgeColor = $statusColors[$row['status']] ?? 'secondary';
                            ?>
                            <div class="mb-3">
                                <span class="badge bg-<?= $badgeColor ?> status-badge text-uppercase">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </div>

                            <?php if ($row['status'] !== 'Cancelled' && $row['status'] !== 'Completed'): ?>
                                <form method="POST" class="mt-auto" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                    <input type="hidden" name="cancel_booking_id" value="<?= htmlspecialchars($row['id']) ?>">
                                    <button type="submit" class="btn btn-danger w-100 fw-semibold">
                                        <i class="fa-solid fa-xmark me-2"></i> Cancel Booking
                                    </button>
                                </form>
                            <?php elseif ($row['status'] === 'Cancelled'): ?>
                                <div class="text-danger text-center mt-auto fw-semibold fst-italic small">Booking Cancelled</div>
                            <?php elseif ($row['status'] === 'Completed'): ?>
                                <div class="text-primary text-center mt-auto fw-semibold fst-italic small">Riding Completed</div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info d-flex align-items-center gap-2">
            <i class="fa-solid fa-info-circle fs-5"></i>
            <span>You haven't made any bookings yet.</span>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
