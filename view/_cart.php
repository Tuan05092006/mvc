<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - E-Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body class="bg-gray-50 font-sans">
    <?php include 'view/includes/notification.php'; ?>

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
                        <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            Shop
                        </a>
                    </div>
                </div>
                
                <!-- Search Bar in Nav -->
                <div class="flex-1 flex items-center justify-center px-2 lg:ml-6 lg:justify-end">
                    <div class="max-w-lg w-full lg:max-w-xs">
                        <label for="search" class="sr-only">Search</label>
                        <form action="search.php" method="GET" class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                            <input id="search" name="q" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-full leading-5 bg-gray-50 placeholder-gray-500 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-200" placeholder="Search products..." type="search">
                        </form>
                    </div>
                </div>

                <div class="flex items-center ml-4">
                    <a href="cart.php" class="p-2 text-blue-600 relative transition-colors">
                        <span class="sr-only">View cart</span>
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <?php if (!empty($_SESSION['cart'])): ?>
                            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-600 rounded-full">
                                <?php echo array_sum($_SESSION['cart']); ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <div class="ml-4 flex items-center md:ml-6">
                        <?php if (isset($_SESSION['user'])): ?>
                            <div class="flex items-center space-x-3">
                                <span class="text-gray-700 text-sm font-medium hidden md:block">Hi, <?php echo htmlspecialchars($_SESSION['user']['full_name']); ?></span>
                                <a href="logout.php" class="text-gray-500 hover:text-red-600 px-3 py-2 rounded-md text-sm font-medium transition-colors" title="Logout">
                                    <i class="fas fa-sign-out-alt text-lg"></i>
                                </a>
                            </div>
                        <?php else: ?>
                            <a href="login.php" class="text-gray-500 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">Login</a>
                            <a href="register.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full text-sm font-medium shadow-md hover:shadow-lg transition-all duration-200">Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-8 flex items-center">
            <i class="fas fa-shopping-cart mr-3 text-blue-600"></i> Shopping Cart
        </h1>

        <?php if (count($cart_items) > 0): ?>
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="lg:w-2/3">
                    <form action="cart.php" method="POST" id="cart-form">
                        <input type="hidden" name="action" value="update">
                        <div class="bg-white shadow-sm border border-gray-100 rounded-xl overflow-hidden">
                            <ul class="divide-y divide-gray-100">
                                <?php foreach ($cart_items as $item): ?>
                                <li class="p-6 flex flex-col sm:flex-row items-center hover:bg-gray-50 transition-colors duration-150">
                                    <div class="flex-shrink-0 w-24 h-24 border border-gray-200 rounded-lg overflow-hidden bg-white">
                                        <?php if (!empty($item['product']['image'])): ?>
                                            <img src="img/<?php echo htmlspecialchars(basename($item['product']['image'])); ?>" alt="<?php echo htmlspecialchars($item['product']['name']); ?>" class="w-full h-full object-contain object-center">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center bg-gray-50 text-gray-300">
                                                <i class="fas fa-image text-2xl"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="ml-4 flex-1 flex flex-col justify-between sm:ml-6 w-full">
                                        <div class="relative pr-9 sm:grid sm:grid-cols-2 sm:gap-x-6 sm:pr-0">
                                            <div>
                                                <div class="flex justify-between">
                                                    <h3 class="text-lg font-bold text-gray-900">
                                                        <a href="product.php?id=<?php echo $item['product']['id']; ?>" class="hover:text-blue-600 transition-colors">
                                                            <?php echo htmlspecialchars($item['product']['name']); ?>
                                                        </a>
                                                    </h3>
                                                </div>
                                                <p class="mt-1 text-sm font-medium text-blue-600"><?php echo number_format($item['product']['price']); ?> VND</p>
                                            </div>

                                            <div class="mt-4 sm:mt-0 sm:pr-9 flex items-center sm:justify-end">
                                                <label for="quantity-<?php echo $item['product']['id']; ?>" class="sr-only">Quantity, <?php echo htmlspecialchars($item['product']['name']); ?></label>
                                                <div class="flex items-center border border-gray-300 rounded-md">
                                                    <input type="number" id="quantity-<?php echo $item['product']['id']; ?>" name="quantities[<?php echo $item['product']['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="w-16 border-none p-2 text-center text-gray-700 focus:ring-0 sm:text-sm bg-transparent">
                                                </div>
                                                
                                                <div class="absolute top-0 right-0">
                                                    <a href="cart.php?action=remove&id=<?php echo $item['product']['id']; ?>" class="-m-2 p-2 inline-flex text-gray-400 hover:text-red-500 transition-colors" title="Remove item">
                                                        <span class="sr-only">Remove</span>
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-4 flex items-center justify-between">
                                            <p class="flex text-sm text-gray-700 space-x-2">
                                                <span>Total: </span>
                                                <span class="font-bold text-gray-900"><?php echo number_format($item['line_total']); ?> VND</span>
                                            </p>
                                        </div>
                                    </div>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="mt-6 flex justify-between items-center">
                            <a href="index.php" class="text-blue-600 hover:text-blue-800 font-medium flex items-center transition-colors">
                                <i class="fas fa-arrow-left mr-2"></i> Continue Shopping
                            </a>
                            <button type="submit" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium py-2 px-6 rounded-lg shadow-sm transition-all duration-200 flex items-center">
                                <i class="fas fa-sync-alt mr-2"></i> Update Cart
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="lg:w-1/3">
                    <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6 sticky top-24">
                        <h2 class="text-lg font-bold text-gray-900 mb-6 border-b pb-4">Order Summary</h2>
                        <div class="flow-root">
                            <dl class="-my-4 text-sm divide-y divide-gray-100">
                                <div class="py-4 flex items-center justify-between">
                                    <dt class="text-gray-600">Subtotal</dt>
                                    <dd class="font-medium text-gray-900"><?php echo number_format($grand_total); ?> VND</dd>
                                </div>
                                <div class="py-4 flex items-center justify-between">
                                    <dt class="text-gray-600">Shipping</dt>
                                    <dd class="font-medium text-green-600">Free</dd>
                                </div>
                                <div class="py-4 flex items-center justify-between border-t border-gray-100">
                                    <dt class="text-lg font-bold text-gray-900">Order Total</dt>
                                    <dd class="text-lg font-bold text-blue-600"><?php echo number_format($grand_total); ?> VND</dd>
                                </div>
                            </dl>
                        </div>
                        <div class="mt-8">
                            <a href="checkout.php" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 border border-transparent rounded-lg shadow-md py-3 px-4 text-base font-bold text-white hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center justify-center transition-all duration-200 transform hover:-translate-y-0.5">
                                Proceed to Checkout <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                        <div class="mt-6 text-center">
                            <p class="text-xs text-gray-400">
                                <i class="fas fa-lock mr-1"></i> Secure Checkout
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-20 bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-blue-50 mb-6">
                    <i class="fas fa-shopping-cart text-4xl text-blue-200"></i>
                </div>
                <h3 class="mt-2 text-xl font-bold text-gray-900">Your cart is empty</h3>
                <p class="mt-2 text-gray-500 max-w-sm mx-auto">Looks like you haven't added anything to your cart yet.</p>
                <div class="mt-8">
                    <a href="index.php" class="inline-flex items-center px-6 py-3 border border-transparent shadow-md text-base font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                        Start Shopping
                    </a>
                </div>
            </div>
        <?php endif; ?>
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
                        Your one-stop destination for all your fashion and lifestyle needs. We bring you the best quality products at affordable prices.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4 text-white">Quick Links</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="index.php" class="hover:text-blue-400 transition-colors">Home</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Shop</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-4 text-white">Customer Service</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 transition-colors">FAQ</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Shipping & Returns</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Order Tracking</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Privacy Policy</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-4 text-white">Newsletter</h3>
                    <p class="text-gray-400 text-sm mb-4">Subscribe to get special offers, free giveaways, and once-in-a-lifetime deals.</p>
                    <form class="flex flex-col space-y-2">
                        <input type="email" placeholder="Enter your email" class="bg-gray-800 text-white border border-gray-700 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium transition-colors">Subscribe</button>
                    </form>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-500 text-sm">&copy; <?php echo date('Y'); ?> E-Shop. All rights reserved.</p>
                <div class="flex space-x-4 mt-4 md:mt-0">
                    <i class="fab fa-cc-visa text-gray-400 text-2xl"></i>
                    <i class="fab fa-cc-mastercard text-gray-400 text-2xl"></i>
                    <i class="fab fa-cc-paypal text-gray-400 text-2xl"></i>
                </div>
            </div>
        </div>
    </footer>
