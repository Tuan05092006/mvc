<?php
require_once '../../core/order_db.php';
require_once '../../core/user_db.php';

$orders = get_all_orders();
$users = get_all_users();

// Map user id to name
$user_map = [];
foreach ($users as $u) {
    $user_map[$u['id']] = $u['full_name'];
}

require_once 'view/_index.php';
?>
