<?php
// cancel_booking.php — Cancel a booking
require_once 'config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.html'); exit;
}

$booking_id = (int)($_GET['id'] ?? 0);
$user_id    = (int)$_SESSION['user_id'];

if ($booking_id <= 0) {
    $_SESSION['errors'] = ['Invalid booking.'];
    header('Location: dashboard.php'); exit;
}

// Fetch the booking — must belong to this user
$result = $conn->query("
    SELECT b.*, c.name AS car_name, c.brand AS car_brand
    FROM bookings b
    JOIN cars c ON b.car_id = c.id
    WHERE b.id = $booking_id AND b.user_id = $user_id
    LIMIT 1
");

if ($result->num_rows === 0) {
    $_SESSION['errors'] = ['Booking not found or access denied.'];
    header('Location: dashboard.php'); exit;
}

$booking = $result->fetch_assoc();

// Cannot cancel completed/past bookings
if ($booking['end_date'] < date('Y-m-d')) {
    $_SESSION['errors'] = ['Cannot cancel a completed booking.'];
    header('Location: dashboard.php'); exit;
}

// Cannot cancel already cancelled bookings
if ($booking['status'] === 'cancelled') {
    $_SESSION['errors'] = ['This booking is already cancelled.'];
    header('Location: dashboard.php'); exit;
}

// Update status to cancelled
$conn->query("
    UPDATE bookings
    SET status = 'cancelled', payment_status = 'refunded'
    WHERE id = $booking_id AND user_id = $user_id
");

$_SESSION['success'] = "✅ Booking for {$booking['car_brand']} {$booking['car_name']} has been cancelled. Refund will be processed in 3-5 business days.";
header('Location: dashboard.php');
exit;
?>