<?php
// product.php - Controller for Product Detail Page

require_once './core/product_db.php';
require_once './core/category_db.php';

// Get product ID from URL
$id = isset($_GET['id']) ? $_GET['id'] : null;

$product = null;
$related_products = [];

if ($id) {
    // Fetch product details
    $product = get_product_by_id($id);

    if ($product) {
        // Fetch related products (same category)
        // Note: We might want to exclude the current product from related list, 
        // but for now let's just get them.
        $related_products = get_products_by_category($product['categories_id']);
        
        // Filter out the current product from related products
        $related_products = array_filter($related_products, function($p) use ($id) {
            return $p['id'] != $id;
        });
    }
}

// Include the view
include './view/_product.php';
?>
