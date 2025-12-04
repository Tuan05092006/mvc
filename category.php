<?php
// category.php - Controller for Category Page

require_once './core/category_db.php';
require_once './core/product_db.php';

// Get category ID from URL
$id = isset($_GET['id']) ? $_GET['id'] : null;

$category = null;
$products = [];

if ($id) {
    // Fetch category details
    $category = get_category_by_id($id);

    if ($category) {
        // Fetch products for this category
        $products = get_products_by_category($id);
    }
}

// Include the view
include './view/_category.php';
?>
