<?php
session_start();
require_once __DIR__ . "/admin/config/db.php";

// Ensure logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch user details including mobile from DB
$stmt = $conn->prepare("SELECT name, email, mobile FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get bike info
$bike_id   = isset($_GET['bike_id']) ? (int)$_GET['bike_id'] : 0;
$pickDate  = $_GET['pickDate'] ?? '';
$dropDate  = $_GET['dropDate'] ?? '';

$stmt = $conn->prepare("SELECT b.*, c.id AS city_id, c.city_name 
                        FROM bikes b 
                        JOIN cities c ON b.city_id = c.id 
                        WHERE b.id = ?");
$stmt->bind_param("i", $bike_id);
$stmt->execute();
$bike = $stmt->get_result()->fetch_assoc();
$stmt->close();

$city_id = $bike['city_id'] ?? 0;
$city    = $bike['city_name'] ?? '';

// Calculate duration & price
$durationHours = $durationDays = $totalPrice = 0;
if ($bike && $pickDate && $dropDate) {
    $pickup = new DateTime($pickDate);
    $drop   = new DateTime($dropDate);

    $durationHours = max(1, ceil(($drop->getTimestamp() - $pickup->getTimestamp()) / 3600));
    $durationDays  = max(1, ceil($durationHours / 24));

    $priceByHour   = $durationHours * $bike['price'];
    $priceByDay    = $durationDays * $bike['price_per_day'];
    $totalPrice    = min($priceByHour, $priceByDay);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - <?= htmlspecialchars($bike['bike_name'] ?? 'Bike') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="card shadow rounded-4 p-4">
        <h4>Checkout</h4>
        <?php if (!$bike): ?>
            <div class="alert alert-danger">Invalid bike selected.</div>
        <?php else: ?>
            <p><strong>Bike:</strong> <?= htmlspecialchars($bike['bike_name']) ?> (<?= htmlspecialchars($city) ?>)</p>
            <p><strong>Pickup:</strong> <?= htmlspecialchars($pickDate) ?></p>
            <p><strong>Drop:</strong> <?= htmlspecialchars($dropDate) ?></p>
            <p><strong>Duration:</strong> <?= $durationHours ?> hour(s) / <?= $durationDays ?> day(s)</p>
            <p><strong>Total Price:</strong> ₹<?= number_format($totalPrice,2) ?></p>

            <form id="checkoutForm">
                <input type="hidden" name="bike_id" value="<?= $bike_id ?>">
                <input type="hidden" name="bike_name" value="<?= htmlspecialchars($bike['bike_name']) ?>">
                <input type="hidden" name="city_id" value="<?= $city_id ?>">
                <input type="hidden" name="city" value="<?= htmlspecialchars($city) ?>">
                <input type="hidden" name="pickDate" value="<?= htmlspecialchars($pickDate) ?>">
                <input type="hidden" name="dropDate" value="<?= htmlspecialchars($dropDate) ?>">
                <input type="hidden" name="totalPrice" value="<?= $totalPrice ?>">

                <!-- Auto-filled from login DB -->
                <div class="mb-3">
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <input type="tel" class="form-control" value="<?= htmlspecialchars($user['mobile']) ?>" disabled>
                </div>

                <button type="button" id="rzp-button" class="btn btn-success w-100">Pay with Razorpay</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('rzp-button').onclick = function(e){
    e.preventDefault();
    let form = document.getElementById('checkoutForm');
    let formData = new FormData(form);

    let payload = {
        bike_id: formData.get("bike_id"),
        bike_name: formData.get("bike_name"),
        city_id: formData.get("city_id"),
        city: formData.get("city"),
        pickDate: formData.get("pickDate"),
        dropDate: formData.get("dropDate"),
        totalPrice: parseFloat(formData.get("totalPrice")),
    };

    var options = {
        "key": "rzp_test_RCMShYWGEbzZlX",
        "amount": payload.totalPrice * 100,
        "currency": "INR",
        "name": "BreezeBike Rentals",
        "description": "Bike Booking Payment",
        "handler": function (response){
            payload.payment_id = response.razorpay_payment_id;

            fetch("process_payment.php", {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = "main.php";
                } else {
                    alert("Booking failed: " + data.message);
                }
            });
        },
        "prefill": {
            "name": "<?= htmlspecialchars($user['name']) ?>",
            "email": "<?= htmlspecialchars($user['email']) ?>",
            "contact": "<?= htmlspecialchars($user['mobile']) ?>" // ✅ DB mobile
        },
        "theme": {"color": "#14b8a6"}
    };
    var rzp1 = new Razorpay(options);
    rzp1.open();
};
</script>
</body>
</html>
