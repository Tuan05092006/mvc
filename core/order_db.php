<?php
// order_db.php
require_once 'connect_db.php';

// --- PHẦN ORDER ---

// Lấy danh sách đơn hàng
function get_all_orders() {
    global $conn;
    $sql = "SELECT * FROM orders ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lấy thông tin đơn hàng theo ID
function get_order_by_id($id) {
    global $conn;
    $sql = "SELECT * FROM orders WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Tạo đơn hàng mới (Trả về ID của đơn hàng vừa tạo)
function create_order($code, $status, $user_id) {
    global $conn;
    $sql = "INSERT INTO orders (code, status, users_id) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$code, $status, $user_id]);
    return $conn->lastInsertId(); // Trả về ID để dùng cho bảng order_details
}

// Cập nhật trạng thái đơn hàng
function update_order_status($id, $status) {
    global $conn;
    $sql = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$status, $id]);
}

// Xóa đơn hàng (và chi tiết đơn hàng)
function delete_order($id) {
    global $conn;
    // Xóa chi tiết trước
    $sql_details = "DELETE FROM order_details WHERE orders_id = ?";
    $stmt_details = $conn->prepare($sql_details);
    $stmt_details->execute([$id]);

    // Xóa đơn hàng
    $sql = "DELETE FROM orders WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

// --- PHẦN ORDER DETAILS ---

// Thêm chi tiết đơn hàng
function add_order_detail($product_id, $order_id, $quantity, $price) {
    global $conn;
    $sql = "INSERT INTO order_details (products_id, orders_id, quantity, price) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$product_id, $order_id, $quantity, $price]);
}

// Lấy chi tiết của một đơn hàng cụ thể (kèm tên sản phẩm)
function get_order_details($order_id) {
    global $conn;
    $sql = "SELECT od.*, p.name as product_name, p.image 
            FROM order_details od 
            JOIN products p ON od.products_id = p.id 
            WHERE od.orders_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$order_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>