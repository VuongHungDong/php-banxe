<?php include __DIR__ . '/header.php'; ?>

<!-- Login Section -->
<section class="min-h-screen flex items-center py-20 relative overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-primary via-secondary to-primary"></div>
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 right-10 w-72 h-72 bg-accent rounded-full filter blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 left-10 w-96 h-96 bg-gold rounded-full filter blur-3xl animate-pulse delay-300"></div>
    </div>
    
    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left - Form -->
            <div class="order-2 lg:order-1 animate-fadeInLeft">
                <div class="glass rounded-3xl p-8">
                    <div class="text-center mb-8">
                        <div class="w-20 h-20 bg-gradient-to-br from-accent to-gold rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-car text-primary text-3xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-white mb-2">Chào mừng trở lại!</h2>
                        <p class="text-gray-400">Đăng nhập để tiếp tục</p>
                    </div>
                    
                    <?php if (isset($error)): ?>
                    <div class="mb-6 p-4 bg-red-500/20 border border-red-500/50 rounded-xl text-red-400 text-sm">
                        <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($success)): ?>
                    <div class="mb-6 p-4 bg-green-500/20 border border-green-500/50 rounded-xl text-green-400 text-sm">
                        <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($success) ?>
                    </div>
                    <?php endif; ?>
                    
                    <form action="login.php<?= isset($_GET['redirect']) ? '?redirect=' . htmlspecialchars($_GET['redirect']) : '' ?>" method="POST" class="space-y-5">
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Email</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" name="email" required
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                       placeholder="email@example.com"
                                       class="w-full bg-secondary border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 transition-all">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Mật khẩu</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" name="password" required
                                       placeholder="••••••••"
                                       id="password"
                                       class="w-full bg-secondary border border-white/10 rounded-xl pl-12 pr-12 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 transition-all">
                                <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition-colors">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" name="remember" class="w-4 h-4 accent-accent">
                                <span class="text-gray-400 text-sm">Ghi nhớ đăng nhập</span>
                            </label>
                            <a href="#" class="text-accent hover:text-gold text-sm font-medium">Quên mật khẩu?</a>
                        </div>
                        
                        <button type="submit" 
                                class="w-full py-4 bg-gradient-to-r from-accent to-gold text-primary font-bold rounded-xl hover:shadow-lg hover:shadow-accent/30 transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-sign-in-alt mr-2"></i>Đăng nhập
                        </button>
                    </form>
                    
                    <!-- Divider -->
                    <div class="flex items-center my-6">
                        <div class="flex-1 h-px bg-white/10"></div>
                        <span class="px-4 text-gray-500 text-sm">hoặc</span>
                        <div class="flex-1 h-px bg-white/10"></div>
                    </div>
                    
                    <!-- Social Login -->
                    <div class="grid grid-cols-2 gap-4">
                        <button class="py-3 bg-[#4267B2] text-white rounded-xl font-medium hover:opacity-90 transition-opacity flex items-center justify-center">
                            <i class="fab fa-facebook-f mr-2"></i>Facebook
                        </button>
                        <button class="py-3 bg-white text-gray-800 rounded-xl font-medium hover:opacity-90 transition-opacity flex items-center justify-center">
                            <img src="https://www.google.com/favicon.ico" class="w-5 h-5 mr-2">Google
                        </button>
                    </div>
                    
                    <!-- Register Link -->
                    <p class="text-center text-gray-400 mt-6">
                        Chưa có tài khoản? 
                        <a href="register.php" class="text-accent hover:text-gold font-medium">Đăng ký ngay</a>
                    </p>
                </div>
            </div>
            
            <!-- Right - Info -->
            <div class="order-1 lg:order-2 hidden lg:block animate-fadeInRight">
                <div class="space-y-6">
                    <div>
                        <span class="inline-block px-4 py-2 bg-accent/20 text-accent rounded-full text-sm font-medium mb-4">
                            <i class="fas fa-sign-in-alt mr-2"></i>Đăng nhập
                        </span>
                        <h1 class="text-4xl font-bold text-white mb-4">
                            Khám Phá <span class="gradient-text">Thế Giới</span> Xe Hơi
                        </h1>
                        <p class="text-gray-400 text-lg leading-relaxed">
                            Đăng nhập để truy cập vào hệ thống và quản lý đơn hàng, danh sách yêu thích của bạn.
                        </p>
                    </div>
                    
                    <!-- Featured Car Preview -->
                    <div class="relative mt-8">
                        <div class="glass rounded-3xl p-6 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=600&q=80" 
                                 alt="Featured Car" 
                                 class="w-full h-64 object-cover rounded-2xl">
                            <div class="mt-4">
                                <span class="text-accent text-sm font-medium">Đang hot</span>
                                <h3 class="text-white font-bold text-xl mt-1">Mercedes-Benz S-Class 2024</h3>
                                <div class="flex items-center justify-between mt-3">
                                    <span class="text-2xl font-bold gradient-text">5.5 tỷ</span>
                                    <a href="product.php?id=1" class="px-4 py-2 bg-accent/20 text-accent rounded-lg font-medium hover:bg-accent hover:text-primary transition-all duration-300">
                                        Xem chi tiết
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Decorative -->
                        <div class="absolute -top-4 -right-4 w-20 h-20 bg-gradient-to-br from-accent to-gold rounded-2xl opacity-30 blur-xl"></div>
                        <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-gradient-to-br from-accent to-gold rounded-full opacity-20 blur-2xl"></div>
                    </div>
                    
                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-4 mt-8">
                        <div class="glass rounded-xl p-4 text-center">
                            <div class="text-2xl font-bold gradient-text">100+</div>
                            <div class="text-gray-400 text-sm">Xe có sẵn</div>
                        </div>
                        <div class="glass rounded-xl p-4 text-center">
                            <div class="text-2xl font-bold gradient-text">20+</div>
                            <div class="text-gray-400 text-sm">Thương hiệu</div>
                        </div>
                        <div class="glass rounded-xl p-4 text-center">
                            <div class="text-2xl font-bold gradient-text">5K+</div>
                            <div class="text-gray-400 text-sm">Khách hàng</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

<?php include __DIR__ . '/footer.php'; ?>
