<?php
// search.php - Controller for Search Results

require_once './core/product_db.php';

// Get search keyword
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

$products = [];
if ($keyword) {
    $products = search_products($keyword);
}

// Include the view
include './view/_search.php';
?>
