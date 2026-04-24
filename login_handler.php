<?php
// ============================================
//  login_handler.php - User Authentication
// ============================================

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($conn->real_escape_string($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';

    // ----- Basic Validation -----
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($pass)) {
        $_SESSION['errors'] = ['Please enter a valid email and password.'];
        header('Location: login.html');
        exit;
    }

    // ----- Fetch user from database -----
    $result = $conn->query("SELECT * FROM users WHERE email = '$email' LIMIT 1");

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($pass, $user['password'])) {
            // Set session variables
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['success']    = 'Welcome back, ' . $user['name'] . '!';
            header('Location: dashboard.php');
            exit;
        }
    }

    // Invalid credentials
    $_SESSION['errors'] = ['Invalid email or password. Please try again.'];
    header('Location: login.html');
    exit;

} else {
    header('Location: login.html');
    exit;
}
?>
