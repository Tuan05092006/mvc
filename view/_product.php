<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product ? htmlspecialchars($product['name']) : 'Product Not Found'; ?> - E-Shop</title>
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
                        <a href="#" class="border-blue-500 text-gray-900 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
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
                    <a href="cart.php" class="p-2 text-gray-400 hover:text-blue-600 relative transition-colors">
                        <span class="sr-only">View cart</span>
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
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
        <?php if ($product): ?>
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                <div class="md:flex">
                    <!-- Product Image -->
                    <div class="md:w-1/2 bg-gray-50">
                        <div class="h-96 md:h-[500px] flex items-center justify-center p-8">
                            <?php if (!empty($product['image'])): ?>
                                <img src="img/<?php echo htmlspecialchars(basename($product['image'])); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="max-w-full max-h-full object-contain drop-shadow-lg hover:scale-105 transition-transform duration-500">
                            <?php else: ?>
                                <i class="fas fa-image text-6xl text-gray-300"></i>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="md:w-1/2 p-8 lg:p-12 flex flex-col">
                        <div class="mb-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-semibold text-blue-600 bg-blue-50 px-3 py-1 rounded-full uppercase tracking-wide">
                                    Category ID: <?php echo $product['categories_id']; ?>
                                </span>
                                <div class="flex text-yellow-400 text-sm">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <span class="text-gray-400 ml-2">(4.5)</span>
                                </div>
                            </div>
                            <h1 class="text-4xl font-extrabold text-gray-900 mt-2 leading-tight"><?php echo htmlspecialchars($product['name']); ?></h1>
                        </div>

                        <div class="mb-8 flex items-center">
                            <span class="text-4xl font-bold text-gray-900"><?php echo number_format($product['price']); ?> <span class="text-xl text-gray-500 font-normal">VND</span></span>
                            <?php if ($product['quantity'] > 0): ?>
                                <span class="ml-6 inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1.5"></i> In Stock (<?php echo $product['quantity']; ?>)
                                </span>
                            <?php else: ?>
                                <span class="ml-6 inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1.5"></i> Out of Stock
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="prose prose-lg text-gray-500 mb-10 flex-1">
                            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                        </div>

                        <!-- Color and Size Selection -->
                        <div class="mb-8 space-y-6">
                            <!-- Color Selection -->
                            <div>
                                <h3 class="text-sm font-medium text-gray-900 mb-3">Color</h3>
                                <div class="flex items-center space-x-3">
                                    <label class="relative -m-0.5 p-0.5 rounded-full flex items-center justify-center cursor-pointer focus:outline-none ring-gray-400">
                                        <input type="radio" name="color" value="white" class="sr-only" aria-labelledby="color-choice-0-label">
                                        <span id="color-choice-0-label" class="sr-only">White</span>
                                        <span aria-hidden="true" class="h-8 w-8 bg-white border border-gray-200 rounded-full ring-2 ring-offset-1 ring-transparent hover:ring-gray-400"></span>
                                    </label>
                                    <label class="relative -m-0.5 p-0.5 rounded-full flex items-center justify-center cursor-pointer focus:outline-none ring-gray-400">
                                        <input type="radio" name="color" value="gray" class="sr-only" aria-labelledby="color-choice-1-label">
                                        <span id="color-choice-1-label" class="sr-only">Gray</span>
                                        <span aria-hidden="true" class="h-8 w-8 bg-gray-200 border border-gray-200 rounded-full ring-2 ring-offset-1 ring-transparent hover:ring-gray-400"></span>
                                    </label>
                                    <label class="relative -m-0.5 p-0.5 rounded-full flex items-center justify-center cursor-pointer focus:outline-none ring-gray-900">
                                        <input type="radio" name="color" value="black" class="sr-only" aria-labelledby="color-choice-2-label">
                                        <span id="color-choice-2-label" class="sr-only">Black</span>
                                        <span aria-hidden="true" class="h-8 w-8 bg-gray-900 border border-gray-200 rounded-full ring-2 ring-offset-1 ring-transparent hover:ring-gray-900"></span>
                                    </label>
                                    <label class="relative -m-0.5 p-0.5 rounded-full flex items-center justify-center cursor-pointer focus:outline-none ring-blue-500">
                                        <input type="radio" name="color" value="blue" class="sr-only" aria-labelledby="color-choice-3-label">
                                        <span id="color-choice-3-label" class="sr-only">Blue</span>
                                        <span aria-hidden="true" class="h-8 w-8 bg-blue-600 border border-gray-200 rounded-full ring-2 ring-offset-1 ring-transparent hover:ring-blue-500"></span>
                                    </label>
                                </div>
                            </div>

                            <!-- Size Selection -->
                            <div>
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm font-medium text-gray-900">Size</h3>
                                    <a href="#" class="text-sm font-medium text-blue-600 hover:text-blue-500">Size guide</a>
                                </div>
                                <div class="grid grid-cols-4 gap-4 sm:grid-cols-8 lg:grid-cols-4 mt-3">
                                    <label class="group relative border rounded-md py-3 px-4 flex items-center justify-center text-sm font-medium uppercase hover:bg-gray-50 focus:outline-none sm:flex-1 cursor-pointer bg-white shadow-sm text-gray-900">
                                        <input type="radio" name="size" value="XS" class="sr-only" aria-labelledby="size-choice-0-label">
                                        <span id="size-choice-0-label">XS</span>
                                        <span class="pointer-events-none absolute -inset-px rounded-md" aria-hidden="true"></span>
                                    </label>
                                    <label class="group relative border rounded-md py-3 px-4 flex items-center justify-center text-sm font-medium uppercase hover:bg-gray-50 focus:outline-none sm:flex-1 cursor-pointer bg-white shadow-sm text-gray-900">
                                        <input type="radio" name="size" value="S" class="sr-only" aria-labelledby="size-choice-1-label">
                                        <span id="size-choice-1-label">S</span>
                                        <span class="pointer-events-none absolute -inset-px rounded-md" aria-hidden="true"></span>
                                    </label>
                                    <label class="group relative border rounded-md py-3 px-4 flex items-center justify-center text-sm font-medium uppercase hover:bg-gray-50 focus:outline-none sm:flex-1 cursor-pointer bg-white shadow-sm text-gray-900">
                                        <input type="radio" name="size" value="M" class="sr-only" aria-labelledby="size-choice-2-label">
                                        <span id="size-choice-2-label">M</span>
                                        <span class="pointer-events-none absolute -inset-px rounded-md" aria-hidden="true"></span>
                                    </label>
                                    <label class="group relative border rounded-md py-3 px-4 flex items-center justify-center text-sm font-medium uppercase hover:bg-gray-50 focus:outline-none sm:flex-1 cursor-pointer bg-white shadow-sm text-gray-900">
                                        <input type="radio" name="size" value="L" class="sr-only" aria-labelledby="size-choice-3-label">
                                        <span id="size-choice-3-label">L</span>
                                        <span class="pointer-events-none absolute -inset-px rounded-md" aria-hidden="true"></span>
                                    </label>
                                    <label class="group relative border rounded-md py-3 px-4 flex items-center justify-center text-sm font-medium uppercase hover:bg-gray-50 focus:outline-none sm:flex-1 cursor-pointer bg-white shadow-sm text-gray-900">
                                        <input type="radio" name="size" value="XL" class="sr-only" aria-labelledby="size-choice-4-label">
                                        <span id="size-choice-4-label">XL</span>
                                        <span class="pointer-events-none absolute -inset-px rounded-md" aria-hidden="true"></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto border-t border-gray-100 pt-8">
                            <form action="cart.php" method="POST" class="flex flex-col sm:flex-row gap-4">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                
                                <div class="w-full sm:w-32">
                                    <label for="quantity" class="sr-only">Quantity</label>
                                    <div class="relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">Qty</span>
                                        </div>
                                        <input type="number" id="quantity" name="quantity" min="1" max="<?php echo $product['quantity']; ?>" value="1" class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-12 sm:text-sm border-gray-300 rounded-lg py-3 border">
                                    </div>
                                </div>

                                <button type="submit" <?php echo ($product['quantity'] <= 0) ? 'disabled' : ''; ?> class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 border border-transparent rounded-lg py-3 px-8 flex items-center justify-center text-base font-bold text-white hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:bg-gray-400 disabled:cursor-not-allowed shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                                    <i class="fas fa-cart-plus mr-2"></i>
                                    Add to Cart
                                </button>
                                
                                <button type="button" class="p-3 rounded-lg border border-gray-300 text-gray-500 hover:bg-gray-50 hover:text-red-500 transition-colors">
                                    <i class="far fa-heart text-xl"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (!empty($related_products)): ?>
            <div class="mt-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-layer-group mr-2 text-blue-600"></i> Related Products
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php foreach ($related_products as $related): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                        <div class="h-48 bg-gray-100 relative overflow-hidden">
                            <a href="product.php?id=<?php echo $related['id']; ?>" class="block w-full h-full">
                                <?php if (!empty($related['image'])): ?>
                                    <img src="img/<?php echo htmlspecialchars(basename($related['image'])); ?>" alt="<?php echo htmlspecialchars($related['name']); ?>" class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <i class="fas fa-image text-3xl"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-opacity duration-300"></div>
                            </a>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-1 truncate">
                                <a href="product.php?id=<?php echo $related['id']; ?>" class="hover:text-blue-600 transition-colors">
                                    <?php echo htmlspecialchars($related['name']); ?>
                                </a>
                            </h3>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-blue-600 font-bold"><?php echo number_format($related['price']); ?> VND</span>
                                <a href="product.php?id=<?php echo $related['id']; ?>" class="text-sm text-gray-500 hover:text-blue-600">View <i class="fas fa-arrow-right ml-1"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="text-center py-12">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-exclamation-triangle text-2xl text-red-500"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Product not found</h2>
                <p class="mt-2 text-gray-500">The product you are looking for does not exist or has been removed.</p>
                <a href="index.php" class="mt-4 inline-block text-blue-600 hover:text-blue-500 font-medium">Back to Home</a>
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

    <script>
        // Handle Size Selection
        const sizeInputs = document.querySelectorAll('input[name="size"]');
        sizeInputs.forEach(input => {
            input.addEventListener('change', function() {
                // Reset all labels
                document.querySelectorAll('input[name="size"]').forEach(i => {
                    const label = i.parentElement;
                    label.classList.remove('ring-2', 'ring-blue-500', 'border-transparent');
                    label.classList.add('border-gray-200');
                });
                
                // Highlight selected label
                if (this.checked) {
                    const label = this.parentElement;
                    label.classList.remove('border-gray-200');
                    label.classList.add('ring-2', 'ring-blue-500', 'border-transparent');
                }
            });
        });

        // Handle Color Selection
        const colorInputs = document.querySelectorAll('input[name="color"]');
        colorInputs.forEach(input => {
            input.addEventListener('change', function() {
                // Reset all spans
                document.querySelectorAll('input[name="color"]').forEach(i => {
                    const span = i.nextElementSibling.nextElementSibling;
                    span.classList.remove('ring-2', 'ring-offset-1');
                });
                
                // Highlight selected span
                if (this.checked) {
                    const span = this.nextElementSibling.nextElementSibling;
                    span.classList.add('ring-2', 'ring-offset-1');
                }
            });
        });
    </script>
