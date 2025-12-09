<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - E-Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body class="bg-gray-50 font-sans">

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
                        <a href="cart.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            Cart
                        </a>
                    </div>
                </div>
                <div class="flex items-center ml-4">
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-700 text-sm font-medium hidden md:block">Hi, <?php echo htmlspecialchars($user['full_name']); ?></span>
                        <a href="logout.php" class="text-gray-500 hover:text-red-600 px-3 py-2 rounded-md text-sm font-medium transition-colors" title="Logout">
                            <i class="fas fa-sign-out-alt text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center mb-8">
            <a href="cart.php" class="text-gray-500 hover:text-blue-600 mr-4 transition-colors">
                <i class="fas fa-arrow-left"></i> Back to Cart
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Checkout</h1>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Shipping Information -->
            <div class="lg:w-2/3">
                <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-8 mb-6">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 mr-4">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">Shipping Information</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input type="text" readonly value="<?php echo htmlspecialchars($user['full_name']); ?>" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-lg bg-gray-50 text-gray-600 sm:text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input type="text" readonly value="<?php echo htmlspecialchars($user['email']); ?>" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-lg bg-gray-50 text-gray-600 sm:text-sm">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-phone text-gray-400"></i>
                                </div>
                                <input type="text" readonly value="<?php echo htmlspecialchars($user['phone']); ?>" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-lg bg-gray-50 text-gray-600 sm:text-sm">
                            </div>
                        </div>
                        
                        <div class="sm:col-span-2 bg-blue-50 rounded-lg p-4 border border-blue-100">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle text-blue-400"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-blue-700">
                                        The order will be shipped to the address associated with your account. 
                                        Please contact support if you need to update your information.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 mr-4">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">Payment Method</h2>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center p-4 border border-blue-200 bg-blue-50 rounded-lg cursor-pointer">
                            <input id="cod" name="payment_method" type="radio" checked class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                            <label for="cod" class="ml-3 block text-sm font-medium text-gray-900 flex-1 flex items-center justify-between">
                                <span>Cash on Delivery (COD)</span>
                                <i class="fas fa-money-bill-wave text-blue-500 text-lg"></i>
                            </label>
                        </div>
                        <div class="flex items-center p-4 border border-gray-200 rounded-lg opacity-60 cursor-not-allowed">
                            <input id="card" name="payment_method" type="radio" disabled class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                            <label for="card" class="ml-3 block text-sm font-medium text-gray-900 flex-1 flex items-center justify-between">
                                <span>Credit Card (Coming Soon)</span>
                                <div class="flex space-x-2">
                                    <i class="fab fa-cc-visa text-gray-400 text-lg"></i>
                                    <i class="fab fa-cc-mastercard text-gray-400 text-lg"></i>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:w-1/3">
                <div class="bg-white shadow-lg border border-gray-100 rounded-xl p-6 sticky top-24">
                    <h2 class="text-lg font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">Order Summary</h2>
                    <ul class="divide-y divide-gray-100 mb-6 max-h-96 overflow-y-auto custom-scrollbar">
                        <?php foreach ($cart_items as $item): ?>
                            <li class="py-4 flex items-start">
                                <div class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-md border border-gray-200 bg-gray-50">
                                    <?php if (!empty($item['product']['image'])): ?>
                                        <img src="img/<?php echo htmlspecialchars(basename($item['product']['image'])); ?>" alt="<?php echo htmlspecialchars($item['product']['name']); ?>" class="h-full w-full object-cover object-center">
                                    <?php else: ?>
                                        <div class="h-full w-full flex items-center justify-center text-gray-400">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="ml-4 flex flex-1 flex-col">
                                    <div>
                                        <div class="flex justify-between text-base font-medium text-gray-900">
                                            <h3 class="line-clamp-1"><?php echo htmlspecialchars($item['product']['name']); ?></h3>
                                            <p class="ml-4"><?php echo number_format($item['line_total']); ?></p>
                                        </div>
                                    </div>
                                    <div class="flex flex-1 items-end justify-between text-sm">
                                        <p class="text-gray-500">Qty <?php echo $item['quantity']; ?></p>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <div class="border-t border-gray-100 pt-4 space-y-2">
                        <div class="flex justify-between text-sm text-gray-600">
                            <p>Subtotal</p>
                            <p><?php echo number_format($grand_total); ?> VND</p>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <p>Shipping</p>
                            <p class="text-green-600 font-medium">Free</p>
                        </div>
                        <div class="flex justify-between text-base font-bold text-gray-900 pt-2 border-t border-gray-100 mt-2">
                            <p>Total</p>
                            <p class="text-blue-600"><?php echo number_format($grand_total); ?> VND</p>
                        </div>
                    </div>

                    <form action="checkout.php" method="POST" class="mt-8">
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 border border-transparent rounded-lg shadow-md py-3 px-4 text-base font-medium text-white hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 flex items-center justify-center">
                            <span>Place Order</span>
                            <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                        <p class="mt-4 text-center text-xs text-gray-500">
                            By placing this order, you agree to our <a href="#" class="text-blue-600 hover:underline">Terms of Service</a> and <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a>.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-16 pb-8 mt-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <a href="index.php" class="text-2xl font-bold text-white mb-4 block">
                        <i class="fas fa-shopping-bag mr-2 text-blue-500"></i>E-Shop
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">
                        Your one-stop destination for all your fashion and lifestyle needs.
                    </p>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4 text-white">Quick Links</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="index.php" class="hover:text-blue-400 transition-colors">Home</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Shop</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-4 text-white">Customer Service</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 transition-colors">FAQ</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Shipping</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-4 text-white">Newsletter</h3>
                    <form class="flex flex-col space-y-2">
                        <input type="email" placeholder="Enter your email" class="bg-gray-800 text-white border border-gray-700 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium transition-colors">Subscribe</button>
                    </form>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-500 text-sm">&copy; <?php echo date('Y'); ?> E-Shop. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
