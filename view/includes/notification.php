<?php if (isset($_SESSION['success_msg'])): ?>
    <div id="notification-toast" class="fixed top-20 right-5 z-50 bg-green-500 text-white px-6 py-4 rounded-lg shadow-xl flex items-center transform transition-all duration-500 translate-y-0 opacity-100">
        <i class="fas fa-check-circle text-2xl mr-3"></i>
        <div>
            <h4 class="font-bold text-lg">Success!</h4>
            <p class="text-sm"><?php echo htmlspecialchars($_SESSION['success_msg']); ?></p>
        </div>
        <button onclick="closeNotification()" class="ml-6 text-white hover:text-gray-200 focus:outline-none">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <?php unset($_SESSION['success_msg']); ?>

    <script>
        // Auto hide after 3 seconds
        setTimeout(function() {
            closeNotification();
        }, 3000);

        function closeNotification() {
            const toast = document.getElementById('notification-toast');
            if (toast) {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-[-20px]', 'opacity-0');
                setTimeout(() => {
                    toast.remove();
                }, 500);
            }
        }
    </script>
<?php endif; ?>