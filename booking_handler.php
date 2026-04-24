<?php
// booking_handler.php — Car Booking Logic v2
require_once 'config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.html'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id        = (int)$_SESSION['user_id'];
    $car_id         = (int)($_POST['car_id'] ?? 0);
    $start_date     = $conn->real_escape_string($_POST['start_date'] ?? '');
    $end_date       = $conn->real_escape_string($_POST['end_date']   ?? '');
    $payment_method = $conn->real_escape_string($_POST['payment_method'] ?? 'card');
    $txn_id         = $conn->real_escape_string($_POST['txn_id'] ?? '');

    $errors = [];
    if ($car_id <= 0) $errors[] = 'Invalid car selection.';
    $today = date('Y-m-d');
    if (empty($start_date) || $start_date < $today) $errors[] = 'Start date must be today or later.';
    if (empty($end_date)   || $end_date <= $start_date) $errors[] = 'End date must be after start date.';

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: booking.php?car_id='.$car_id); exit;
    }

    $car_result = $conn->query("SELECT * FROM cars WHERE id = $car_id LIMIT 1");
    if ($car_result->num_rows === 0) {
        $_SESSION['errors'] = ['Car not found.'];
        header('Location: index.php'); exit;
    }
    $car = $car_result->fetch_assoc();

    $start = new DateTime($start_date);
    $end   = new DateTime($end_date);
    $days  = $end->diff($start)->days;
    $total_price = $days * $car['price_per_day'];

    // Conflict check
    $conflict = $conn->query("
        SELECT id FROM bookings
        WHERE car_id = $car_id
          AND status = 'confirmed'
          AND NOT (end_date <= '$start_date' OR start_date >= '$end_date')
        LIMIT 1
    ");
    if ($conflict->num_rows > 0) {
        $_SESSION['errors'] = ['Car already booked for selected dates. Please choose different dates.'];
        header('Location: booking.php?car_id='.$car_id); exit;
    }

    $sql = "INSERT INTO bookings
              (user_id, car_id, start_date, end_date, total_price, status, payment_method, payment_status, txn_id)
            VALUES
              ($user_id, $car_id, '$start_date', '$end_date', $total_price,
               'confirmed', '$payment_method', 'paid', '$txn_id')";

    if ($conn->query($sql)) {
        $methodLabel = ucfirst($payment_method);
        $_SESSION['success'] = "🎉 Booking confirmed via {$methodLabel}! {$car['brand']} {$car['name']} booked for {$days} day(s). Total: \${$total_price}. TXN: {$txn_id}";
        header('Location: dashboard.php'); exit;
    } else {
        $_SESSION['errors'] = ['Booking failed. Please try again.'];
        header('Location: booking.php?car_id='.$car_id); exit;
    }
} else {
    header('Location: index.php'); exit;
}
?>
