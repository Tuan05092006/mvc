<?php
session_start();
require_once './core/order_db.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$order = null;

if ($order_id > 0) {
    $order = get_order_by_id($order_id);
    // Security check: Ensure the order belongs to the logged-in user
    if ($order && $order['users_id'] != $_SESSION['user']['id']) {
        $order = null;
    }
}

include './view/_success.php';
?>
