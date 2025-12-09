<?php
// cart.php - Controller for Shopping Cart
session_start();

require_once './core/product_db.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'add') {
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

        if ($product_id > 0 && $quantity > 0) {
            // Check if product exists (optional but good practice)
            $product = get_product_by_id($product_id);
            if ($product) {
                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id] += $quantity;
                } else {
                    $_SESSION['cart'][$product_id] = $quantity;
                }
                $_SESSION['success_msg'] = "Product added to cart successfully!";
            }
        }

        // Check for AJAX request
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'success',
                'message' => 'Product added to cart successfully!',
                'cart_count' => array_sum($_SESSION['cart'])
            ]);
            exit;
        }

        // Redirect back to the previous page if possible, else cart
        if (isset($_SERVER['HTTP_REFERER'])) {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        } else {
            header('Location: cart.php');
        }
        exit;
    }

    if ($action === 'update') {
        $quantities = isset($_POST['quantities']) ? $_POST['quantities'] : [];
        foreach ($quantities as $pid => $qty) {
            $pid = intval($pid);
            $qty = intval($qty);
            if ($qty > 0) {
                $_SESSION['cart'][$pid] = $qty;
            } else {
                unset($_SESSION['cart'][$pid]);
            }
        }
        header('Location: cart.php');
        exit;
    }
}

// Handle Remove via GET
if (isset($_GET['action']) && $_GET['action'] === 'remove') {
    $product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($product_id > 0) {
        unset($_SESSION['cart'][$product_id]);
    }
    header('Location: cart.php');
    exit;
}

// Prepare data for view
$cart_items = [];
$grand_total = 0;

if (!empty($_SESSION['cart'])) {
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
}

// Include view
include './view/_cart.php';
?>
