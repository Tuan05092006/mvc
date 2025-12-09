<?php
// index.php - Controller for the Homepage
session_start();

require_once './core/category_db.php';
require_once './core/product_db.php';

// Fetch data
$categories = get_all_categories();
$products = get_all_products();

// Include the view
include './view/_index.php';
?>