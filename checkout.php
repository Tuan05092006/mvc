<?php
session_start();
require_once './core/order_db.php';
require_once './core/product_db.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

// Check if cart is empty
if (empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit;
}

// Prepare cart data for view and calculation
$cart_items = [];
$grand_total = 0;

foreach ($_SESSION['cart'] as $pid => $qty) {
    $product = get_product_by_id($pid);
    if ($product) {
        $line_total = $product['price'] * $qty;
        $grand_total += $line_total;
        
        $cart_items[] = [
            'product' => $product,
            'quantity' => $qty,
            'line_total' => $line_total
        ];
    }
}

// Handle Place Order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Generate Order Code
    $code = 'ORD-' . strtoupper(uniqid());
    $status = 'processing';
    $user_id = $user['id'];

    // Create Order
    $order_id = create_order($code, $status, $user_id);

    if ($order_id) {
        // Add Order Details
        foreach ($cart_items as $item) {
            add_order_detail($item['product']['id'], $order_id, $item['quantity'], $item['product']['price']);
        }

        // Clear Cart
        unset($_SESSION['cart']);

        // Redirect to Success Page
        header('Location: success.php?order_id=' . $order_id);
        exit;
    } else {
        // Handle error (optional)
        echo "Failed to create order.";
    }
}

include './view/_checkout.php';
?>
