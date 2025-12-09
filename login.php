<?php
session_start();
require_once './core/user_db.php';

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $user = check_login($email, $password);
        if ($user) {
            $_SESSION['user'] = $user;
            // Redirect based on role or to home
            if ($user['role'] === 'admin') {
                header('Location: admin/index.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}

include './view/_login.php';
?>
