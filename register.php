<?php
session_start();
require_once './core/user_db.php';

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($full_name) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (check_email_exists($email)) {
        $error = "Email already exists.";
    } else {
        if (add_user($full_name, $email, $phone, $password)) {
            // Registration successful
            header('Location: login.php');
            exit;
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}

include './view/_register.php';
?>
