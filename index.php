<?php
// index.php

// 1. Nhúng file chứa hàm bạn muốn dùng
require_once './core/product_db.php';
require_once './core/category_db.php';

// 2. Gọi hàm
// Ví dụ: Lấy danh sách sản phẩm
// $products = get_all_products();

// // 3. Hiển thị
// foreach ($products as $p) {
//     echo "Tên: " . $p['name'] . " - Giá: " . $p['price'] . "<br>";
// }

// Ví dụ: Thêm danh mục mới
add_category("Điện thoại");
echo "Đã thêm danh mục mới.<br>";
// Lấy và hiển thị tất cả danh mục
$categories = get_all_categories();
foreach ($categories as $c) {
    echo "Danh mục: " . $c['name'] . "<br>";
}
?>