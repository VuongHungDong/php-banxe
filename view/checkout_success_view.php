<?php include __DIR__ . '/header.php'; ?>

<!-- Success Section -->
<section class="min-h-screen flex items-center py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-primary via-secondary to-primary"></div>
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 left-1/4 w-72 h-72 bg-green-500 rounded-full filter blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-1/4 w-96 h-96 bg-accent rounded-full filter blur-3xl animate-pulse delay-300"></div>
    </div>
    
    <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center">
        <!-- Success Icon -->
        <div class="mb-8 animate-scaleIn">
            <div class="w-32 h-32 bg-green-500/20 rounded-full flex items-center justify-center mx-auto relative">
                <div class="w-24 h-24 bg-green-500/30 rounded-full flex items-center justify-center">
                    <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center animate-pulse-glow">
                        <i class="fas fa-check text-white text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Message -->
        <h1 class="text-3xl md:text-4xl font-bold text-white mb-4 animate-fadeInUp">
            Đặt Hàng <span class="text-green-400">Thành Công!</span>
        </h1>
        
        <p class="text-gray-400 text-lg mb-8 animate-fadeInUp delay-100">
            Cảm ơn bạn đã tin tưởng LuxuryCars. Đơn hàng của bạn đã được tiếp nhận và đang được xử lý.
        </p>
        
        <!-- Order Info -->
        <div class="glass rounded-2xl p-6 mb-8 animate-fadeInUp delay-200">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-receipt text-accent"></i>
                    </div>
                    <div class="text-gray-400 text-sm">Mã đơn hàng</div>
                    <div class="text-white font-bold text-lg">#<?= str_pad($order['id'] ?? '1', 6, '0', STR_PAD_LEFT) ?></div>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-calendar text-accent"></i>
                    </div>
                    <div class="text-gray-400 text-sm">Ngày đặt</div>
                    <div class="text-white font-bold text-lg"><?= date('d/m/Y', strtotime($order['created_at'] ?? 'now')) ?></div>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-money-bill-wave text-accent"></i>
                    </div>
                    <div class="text-gray-400 text-sm">Tổng tiền</div>
                    <div class="text-white font-bold text-lg gradient-text"><?= number_format(($order['total_amount'] ?? 5500000000) / 1000000000, 1) ?> tỷ</div>
                </div>
            </div>
        </div>
        
        <!-- Order Items -->
        <?php if (!empty($orderItems)): ?>
        <div class="glass rounded-2xl p-6 mb-8 text-left animate-fadeInUp delay-300">
            <h3 class="text-white font-bold mb-4">Sản phẩm đã đặt</h3>
            <div class="space-y-4">
                <?php foreach ($orderItems as $item): ?>
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 bg-secondary">
                        <img src="<?= $item['image'] ?? 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=100&q=80' ?>" 
                             alt="<?= htmlspecialchars($item['product_name']) ?>" 
                             class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1">
                        <h4 class="text-white font-medium"><?= htmlspecialchars($item['product_name']) ?></h4>
                        <p class="text-gray-400 text-sm">SL: <?= $item['quantity'] ?></p>
                    </div>
                    <div class="text-accent font-bold"><?= number_format($item['price'] / 1000000000, 1) ?> tỷ</div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Next Steps -->
        <div class="glass rounded-2xl p-6 mb-8 animate-fadeInUp delay-400">
            <h3 class="text-white font-bold mb-4">Bước tiếp theo</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-left">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center flex-shrink-0 text-primary font-bold">1</div>
                    <div>
                        <h4 class="text-white font-medium">Xác nhận</h4>
                        <p class="text-gray-400 text-sm">Chúng tôi sẽ gọi điện xác nhận trong 24h</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0 text-white font-bold">2</div>
                    <div>
                        <h4 class="text-white font-medium">Thanh toán</h4>
                        <p class="text-gray-400 text-sm">Hoàn tất thanh toán theo phương thức đã chọn</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0 text-white font-bold">3</div>
                    <div>
                        <h4 class="text-white font-medium">Nhận xe</h4>
                        <p class="text-gray-400 text-sm">Nhận xe tại showroom hoặc giao tận nơi</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fadeInUp delay-500">
            <a href="home.php" 
               class="px-8 py-4 bg-gradient-to-r from-accent to-gold text-primary font-bold rounded-xl hover:shadow-lg hover:shadow-accent/30 transition-all duration-300">
                <i class="fas fa-home mr-2"></i>Về trang chủ
            </a>
            <a href="category.php" 
               class="px-8 py-4 bg-white/10 border border-white/20 text-white font-bold rounded-xl hover:bg-white/20 transition-all duration-300">
                <i class="fas fa-car mr-2"></i>Tiếp tục mua sắm
            </a>
        </div>
        
        <!-- Contact -->
        <div class="mt-8 text-gray-400 text-sm animate-fadeInUp delay-500">
            Có thắc mắc? Liên hệ hotline <a href="tel:0123456789" class="text-accent hover:text-gold">0123 456 789</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
