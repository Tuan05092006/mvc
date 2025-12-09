<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - E-Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body class="bg-gray-50 font-sans flex flex-col min-h-screen">

    <!-- Navigation -->
    <nav class="bg-white/90 backdrop-blur-md shadow-sm sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="index.php" class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">
                            <i class="fas fa-shopping-bag mr-2 text-blue-600"></i>E-Shop
                        </a>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        <a href="index.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-lg w-full space-y-8 text-center bg-white p-10 rounded-2xl shadow-xl border border-gray-100">
            <?php if ($order): ?>
                <div>
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-6 animate-bounce">
                        <i class="fas fa-check text-green-600 text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">
                        Order Placed Successfully!
                    </h2>
                    <p class="text-gray-500 mb-6">
                        Thank you for your purchase. Your order has been received and is being processed.
                    </p>
                    
                    <div class="bg-gray-50 rounded-lg p-4 mb-8 border border-gray-200">
                        <p class="text-sm text-gray-500 mb-1">Order Code</p>
                        <p class="text-2xl font-mono font-bold text-blue-600 tracking-wider"><?php echo htmlspecialchars($order['code']); ?></p>
                    </div>
                    
                    <div class="space-y-3">
                        <a href="index.php" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-md hover:shadow-lg transition-all duration-200">
                            <i class="fas fa-shopping-bag mr-2"></i> Continue Shopping
                        </a>
                        <a href="#" class="w-full inline-flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                            <i class="fas fa-file-invoice mr-2"></i> View Order Details
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div>
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-red-100 mb-6">
                        <i class="fas fa-times text-red-600 text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">
                        Order Not Found
                    </h2>
                    <p class="text-gray-500 mb-8">
                        We couldn't find the order details you were looking for. It might have been removed or the link is invalid.
                    </p>
                    <a href="index.php" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                        <i class="fas fa-home mr-2"></i> Return to Home
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-12 pb-8 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <a href="index.php" class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-shopping-bag mr-2 text-blue-500"></i>E-Shop
                    </a>
                    <p class="text-gray-400 text-sm mt-2">Your premium shopping destination.</p>
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-500">
                &copy; <?php echo date('Y'); ?> E-Shop. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
