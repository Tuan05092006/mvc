<?php
// user_db.php
require_once 'connect_db.php';

// Lấy danh sách tất cả users
function get_all_users() {
    global $conn;
    $sql = "SELECT * FROM users";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lấy thông tin 1 user theo ID
function get_user_by_id($id) {
    global $conn;
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Thêm user mới
function add_user($full_name, $email, $phone, $password, $role = 'user') {
    global $conn;
    // Mã hóa mật khẩu trước khi lưu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); 
    
    $sql = "INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$full_name, $email, $phone, $hashed_password, $role]);
}

// Kiểm tra đăng nhập
function check_login($email, $password) {
    global $conn;
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

// Kiểm tra email tồn tại
function check_email_exists($email) {
    global $conn;
    $sql = "SELECT COUNT(*) FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);
    return $stmt->fetchColumn() > 0;
}

// Cập nhật user
function update_user($id, $full_name, $email, $phone, $role) {
    global $conn;
    $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?, role = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$full_name, $email, $phone, $role, $id]);
}

// Xóa user
function delete_user($id) {
    global $conn;
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}
?>