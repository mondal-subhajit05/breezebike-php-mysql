<?php
session_start();
require_once __DIR__ . "/admin/config/db.php";

// Ensure login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Login required"]);
    exit;
}
$user_id = $_SESSION['user_id'];

// ✅ Fetch user details from DB (not from form)
$stmt = $conn->prepare("SELECT name, email, mobile FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($user_name, $email, $mobile);
$stmt->fetch();
$stmt->close();

// ✅ Get JSON data from checkout
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid input"]);
    exit;
}

$bike_id   = $data['bike_id'] ?? 0;
$bike_name = $data['bike_name'] ?? '';
$city_id   = $data['city_id'] ?? 0;
$city      = $data['city'] ?? '';
$pickDate  = $data['pickDate'] ?? '';
$dropDate  = $data['dropDate'] ?? '';
$total     = $data['totalPrice'] ?? 0;
$txn_id    = $data['payment_id'] ?? '';
$payment   = "Razorpay";
$status    = "Pending";

// ✅ Insert booking
$stmt = $conn->prepare("INSERT INTO bookings 
    (user_id, user_name, email, mobile, bike_id, bike_name, city_id, city, start_date, end_date, total_price, payment_method, transaction_id, status) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "isssisssssdsss",
    $user_id,
    $user_name,
    $email,
    $mobile,
    $bike_id,
    $bike_name,
    $city_id,
    $city,
    $pickDate,
    $dropDate,
    $total,
    $payment,
    $txn_id,
    $status
);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "booking_id" => $stmt->insert_id]);
} else {
    echo json_encode(["success" => false, "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
