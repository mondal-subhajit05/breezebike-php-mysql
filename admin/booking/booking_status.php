<?php
session_start();

if (!isset($_SESSION['admin'])) { 
    header("Location: ../index.php"); 
    exit; 
}

require_once("../config/db.php");

// === Move POST handling and redirect before includes ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
    $bookingId = intval($_POST['booking_id']);
    $status    = $_POST['status'];

    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $bookingId);

    if ($stmt->execute()) {
        $_SESSION['flash_message'] = "Booking status updated successfully.";
        $_SESSION['flash_alert'] = "success";
    } else {
        $_SESSION['flash_message'] = "Failed to update booking status.";
        $_SESSION['flash_alert'] = "danger";
    }

    // Redirect here BEFORE including sidebar/header
    header("Location: booking_status.php");
    exit;
}

include("../includes/header.php");
include("../includes/sidebar.php");

// Fetch bookings and join user, bike, city tables to get names and bike image
$sql = "SELECT 
    bk.id, 
    u.name AS user_name, 
    bi.bike_name AS bike_name, 
    bi.bike_image AS bike_image,  
    c.city_name AS city_name, 
    bk.start_date, 
    bk.end_date, 
    bk.total_price, 
    bk.payment_method, 
    bk.transaction_id, 
    bk.status
FROM bookings bk
LEFT JOIN users u ON bk.user_id = u.id
LEFT JOIN bikes bi ON bk.bike_id = bi.id
LEFT JOIN cities c ON bk.city_id = c.id
ORDER BY id DESC";

$res = $conn->query($sql);

// Status icons array with new "Completed" status
$statusIcon = [
    'Pending'   => '<i class="fa-solid fa-hourglass-half text-warning me-1"></i>',
    'Confirmed' => '<i class="fa-solid fa-circle-check text-success me-1"></i>',
    'Cancelled' => '<i class="fa-solid fa-circle-xmark text-danger me-1"></i>',
    'Completed' => '<i class="fa-solid fa-check-double text-primary me-1"></i>'
];
?>

<div class="container py-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fa-solid fa-calendar-check me-2"></i>Booking Status</h4>
        </div>

        <div class="card-body">

            <?php if (isset($_SESSION['flash_message'])): 
                $alertType = $_SESSION['flash_alert'] ?? 'info';
                $icon = $alertType === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation';
            ?>
                <div class="alert alert-<?= $alertType ?> alert-dismissible fade show text-center fw-semibold" role="alert">
                    <i class="fa-solid <?= $icon ?> me-2"></i>
                    <?= htmlspecialchars($_SESSION['flash_message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php 
                unset($_SESSION['flash_message'], $_SESSION['flash_alert']);
            endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark text-center align-middle">
                        <tr>
                            <th><i class="fa-solid fa-user"></i> Customer</th>
                            <th class="text-start"><i class="fa-solid fa-motorcycle"></i> Bike</th>
                            <th><i class="fa-solid fa-city"></i> City</th>
                            <th><i class="fa-solid fa-calendar-days"></i> Start</th>
                            <th><i class="fa-solid fa-calendar-days"></i> End </th>
                            <th><i class="fa-solid fa-money-bill"></i>Price</th>
                            <th><i class="fa-solid fa-credit-card"></i> Method</th>
                            <th class="text-break"><i class="fa-solid fa-hashtag"></i> Trans.ID</th>
                            <th><i class="fa-solid fa-info-circle"></i> Status</th>
                            <th><i class="fa-solid fa-pen-to-square"></i> Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($res && $res->num_rows > 0): ?>
                            <?php while ($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td class="text-center"><?= htmlspecialchars($row['user_name']) ?></td>
                                    <td class="text-start">
                                        <div class="d-flex align-items-center gap-3">
                                            <?php 
                                                $bikeImg = !empty($row['bike_image']) 
                                                    ? "../assets/images/bikes/" . htmlspecialchars($row['bike_image']) 
                                                    : "../assets/images/bikes/placeholder.jpg";
                                            ?>
                                            <img src="<?= $bikeImg ?>" alt="<?= htmlspecialchars($row['bike_name']) ?>" width="60" height="40" class="rounded" style="object-fit: contain;">
                                            <span class="fw-semibold"><?= htmlspecialchars($row['bike_name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center"><?= htmlspecialchars($row['city_name']) ?></td>
                                    <td class="text-center"><?= date('d M Y', strtotime($row['start_date'])) ?></td>
                                    <td class="text-center"><?= date('d M Y', strtotime($row['end_date'])) ?></td>
                                    <td class="text-center text-success fw-bold">₹<?= number_format($row['total_price'], 2) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['payment_method']) ?></td>
                                    <td class="text-break text-center"><?= htmlspecialchars($row['transaction_id']) ?></td>
                                    <td class="text-center">
                                        <?php
                                        // Add Bootstrap badges for statuses
                                        $statusColors = [
                                            'Pending' => 'warning',
                                            'Confirmed' => 'success',
                                            'Cancelled' => 'danger',
                                            'Completed' => 'primary'
                                        ];
                                        $badgeColor = $statusColors[$row['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?= $badgeColor ?> text-uppercase px-3 py-2">
                                            <?= $statusIcon[$row['status']] ?? '' ?>
                                            <?= htmlspecialchars($row['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center" style="min-width: 160px;">
                                        <form method="POST" class="d-flex justify-content-center align-items-center gap-3">
                                            <input type="hidden" name="booking_id" value="<?= htmlspecialchars($row['id']) ?>">
                                            <select name="status" class="form-select form-select-sm" required>
                                                <option value="Pending" <?= $row['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                <option value="Confirmed" <?= $row['status'] === 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                                <option value="Cancelled" <?= $row['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                                <option value="Completed" <?= $row['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary px-2" title="Update Status">
                                                <i class="fa-solid fa-floppy-disk"></i>
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted fst-italic py-3">No bookings found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
