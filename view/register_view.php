<?php include __DIR__ . '/header.php'; ?>

<!-- Register Section -->
<section class="min-h-screen flex items-center py-20 relative overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-primary via-secondary to-primary"></div>
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 left-10 w-72 h-72 bg-accent rounded-full filter blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-gold rounded-full filter blur-3xl animate-pulse delay-300"></div>
    </div>
    
    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left - Info -->
            <div class="hidden lg:block animate-fadeInLeft">
                <div class="space-y-6">
                    <div>
                        <span class="inline-block px-4 py-2 bg-accent/20 text-accent rounded-full text-sm font-medium mb-4">
                            <i class="fas fa-user-plus mr-2"></i>Đăng ký thành viên
                        </span>
                        <h1 class="text-4xl font-bold text-white mb-4">
                            Trở Thành <span class="gradient-text">Thành Viên</span>
                        </h1>
                        <p class="text-gray-400 text-lg leading-relaxed">
                            Đăng ký để nhận những ưu đãi độc quyền và trải nghiệm dịch vụ tốt nhất từ LuxuryCars.
                        </p>
                    </div>
                    
                    <!-- Benefits -->
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4 group">
                            <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center group-hover:bg-accent group-hover:text-primary transition-all duration-300">
                                <i class="fas fa-tags text-accent group-hover:text-primary"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-medium">Ưu đãi độc quyền</h4>
                                <p class="text-gray-400 text-sm">Giảm giá đặc biệt dành riêng cho thành viên</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4 group">
                            <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center group-hover:bg-accent group-hover:text-primary transition-all duration-300">
                                <i class="fas fa-bell text-accent group-hover:text-primary"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-medium">Thông báo sớm nhất</h4>
                                <p class="text-gray-400 text-sm">Cập nhật xe mới trước mọi người</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4 group">
                            <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center group-hover:bg-accent group-hover:text-primary transition-all duration-300">
                                <i class="fas fa-history text-accent group-hover:text-primary"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-medium">Quản lý đơn hàng</h4>
                                <p class="text-gray-400 text-sm">Theo dõi lịch sử và trạng thái đơn hàng</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4 group">
                            <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center group-hover:bg-accent group-hover:text-primary transition-all duration-300">
                                <i class="fas fa-heart text-accent group-hover:text-primary"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-medium">Danh sách yêu thích</h4>
                                <p class="text-gray-400 text-sm">Lưu xe yêu thích để xem sau</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right - Form -->
            <div class="animate-fadeInRight">
                <div class="glass rounded-3xl p-8">
                    <div class="text-center mb-8 lg:hidden">
                        <h2 class="text-2xl font-bold text-white mb-2">Đăng Ký</h2>
                        <p class="text-gray-400">Tạo tài khoản mới</p>
                    </div>
                    
                    <?php if (isset($error)): ?>
                    <div class="mb-6 p-4 bg-red-500/20 border border-red-500/50 rounded-xl text-red-400 text-sm">
                        <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>
                    
                    <form action="register.php" method="POST" class="space-y-5">
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Họ và tên *</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" name="fullname" required
                                       value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>"
                                       placeholder="Nguyễn Văn A"
                                       class="w-full bg-secondary border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 transition-all">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Email *</label>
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
                            <label class="block text-gray-400 text-sm mb-2">Số điện thoại</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                                    <i class="fas fa-phone"></i>
                                </span>
                                <input type="tel" name="phone"
                                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                                       placeholder="0123 456 789"
                                       class="w-full bg-secondary border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 transition-all">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Mật khẩu *</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" name="password" required minlength="6"
                                       placeholder="Ít nhất 6 ký tự"
                                       id="password"
                                       class="w-full bg-secondary border border-white/10 rounded-xl pl-12 pr-12 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 transition-all">
                                <button type="button" onclick="togglePassword('password')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition-colors">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Xác nhận mật khẩu *</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" name="confirm_password" required minlength="6"
                                       placeholder="Nhập lại mật khẩu"
                                       id="confirm_password"
                                       class="w-full bg-secondary border border-white/10 rounded-xl pl-12 pr-12 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 transition-all">
                                <button type="button" onclick="togglePassword('confirm_password')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition-colors">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-3">
                            <input type="checkbox" name="agree_terms" required class="w-5 h-5 mt-0.5 accent-accent">
                            <span class="text-gray-400 text-sm">
                                Tôi đồng ý với <a href="#" class="text-accent hover:text-gold">Điều khoản dịch vụ</a> 
                                và <a href="#" class="text-accent hover:text-gold">Chính sách bảo mật</a>
                            </span>
                        </div>
                        
                        <button type="submit" 
                                class="w-full py-4 bg-gradient-to-r from-accent to-gold text-primary font-bold rounded-xl hover:shadow-lg hover:shadow-accent/30 transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-user-plus mr-2"></i>Đăng ký ngay
                        </button>
                    </form>
                    
                    <!-- Divider -->
                    <div class="flex items-center my-6">
                        <div class="flex-1 h-px bg-white/10"></div>
                        <span class="px-4 text-gray-500 text-sm">hoặc</span>
                        <div class="flex-1 h-px bg-white/10"></div>
                    </div>
                    
                    <!-- Social Register -->
                    <div class="grid grid-cols-2 gap-4">
                        <button class="py-3 bg-[#4267B2] text-white rounded-xl font-medium hover:opacity-90 transition-opacity flex items-center justify-center">
                            <i class="fab fa-facebook-f mr-2"></i>Facebook
                        </button>
                        <button class="py-3 bg-white text-gray-800 rounded-xl font-medium hover:opacity-90 transition-opacity flex items-center justify-center">
                            <img src="https://www.google.com/favicon.ico" class="w-5 h-5 mr-2">Google
                        </button>
                    </div>
                    
                    <!-- Login Link -->
                    <p class="text-center text-gray-400 mt-6">
                        Đã có tài khoản? 
                        <a href="login.php" class="text-accent hover:text-gold font-medium">Đăng nhập</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = input.nextElementSibling.querySelector('i');
        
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
    
    // Validate password match
    document.querySelector('form').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Mật khẩu xác nhận không khớp!');
        }
    });
</script>

<?php include __DIR__ . '/footer.php'; ?>
