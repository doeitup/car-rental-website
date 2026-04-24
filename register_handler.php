<?php
// ============================================
//  register_handler.php - User Registration
// ============================================

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize and retrieve inputs
    $name  = trim($conn->real_escape_string($_POST['name'] ?? ''));
    $email = trim($conn->real_escape_string($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // ----- Validation -----
    $errors = [];

    if (empty($name) || strlen($name) < 2) {
        $errors[] = 'Name must be at least 2 characters.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($pass) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if ($pass !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: register.html');
        exit;
    }

    // ----- Check if email already exists -----
    $check = $conn->query("SELECT id FROM users WHERE email = '$email' LIMIT 1");
    if ($check->num_rows > 0) {
        $_SESSION['errors'] = ['An account with this email already exists.'];
        header('Location: register.html');
        exit;
    }

    // ----- Hash password and insert user -----
    $hashed = password_hash($pass, PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed')";

    if ($conn->query($sql)) {
        // Auto-login after registration
        $user = $conn->query("SELECT * FROM users WHERE email = '$email' LIMIT 1")->fetch_assoc();
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email']= $user['email'];
        $_SESSION['success']   = 'Registration successful! Welcome, ' . $user['name'] . '.';
        header('Location: dashboard.php');
        exit;
    } else {
        $_SESSION['errors'] = ['Something went wrong. Please try again.'];
        header('Location: register.html');
        exit;
    }

} else {
    header('Location: register.html');
    exit;
}
?>
