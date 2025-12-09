<?php
$script_name = $_SERVER['SCRIPT_NAME'];
$admin_root = '/mvc/admin';
if (preg_match('|^(.*/admin)|', $script_name, $matches)) {
    $admin_root = $matches[1];
}
$project_root = dirname($admin_root);
?>
<!-- Sidebar -->
<div class="w-64 bg-gray-800 min-h-screen text-white flex flex-col transition-all duration-300">
    <div class="h-16 flex items-center justify-center border-b border-gray-700">
        <h1 class="text-2xl font-bold">Admin Panel</h1>
    </div>
    <nav class="flex-1 py-6">
        <ul class="space-y-2">
            <li>
                <a href="<?php echo $admin_root; ?>/index.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/index.php') !== false || $_SERVER['REQUEST_URI'] == $admin_root . '/') ? 'bg-gray-700' : ''; ?>">
                    <span class="mr-2">🏠</span> Dashboard
                </a>
            </li>
            <li>
                <a href="<?php echo $admin_root; ?>/category/index.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/category/') !== false) ? 'bg-gray-700' : ''; ?>">
                    <span class="mr-2">📂</span> Categories
                </a>
            </li>
            <li>
                <a href="<?php echo $admin_root; ?>/product/index.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/product/') !== false) ? 'bg-gray-700' : ''; ?>">
                    <span class="mr-2">📦</span> Products
                </a>
            </li>
            <li>
                <a href="<?php echo $admin_root; ?>/user/index.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/user/') !== false) ? 'bg-gray-700' : ''; ?>">
                    <span class="mr-2">👥</span> Users
                </a>
            </li>
            <li>
                <a href="<?php echo $admin_root; ?>/order/index.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/order/') !== false) ? 'bg-gray-700' : ''; ?>">
                    <span class="mr-2">🛒</span> Orders
                </a>
            </li>
        </ul>
    </nav>
    <div class="p-4 border-t border-gray-700">
        <a href="<?php echo $project_root; ?>/index.php" class="block py-2 px-4 rounded bg-red-600 hover:bg-red-700 text-center text-white transition duration-200">
            Logout / Home
        </a>
    </div>
</div>
