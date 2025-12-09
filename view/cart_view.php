<?php include __DIR__ . '/header.php'; ?>

<?php
$cartData = $cartDetails;
?>

<!-- Page Header -->
<section class="relative py-16 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-primary via-secondary to-primary"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-accent rounded-full filter blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span
            class="inline-block px-4 py-2 bg-accent/20 text-accent rounded-full text-sm font-medium mb-4 animate-fadeInUp">
            <i class="fas fa-shopping-cart mr-2"></i>Giỏ hàng
        </span>
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 animate-fadeInUp delay-100">
            Giỏ Hàng <span class="gradient-text">Của Bạn</span>
        </h1>

        <!-- Breadcrumb -->
        <nav class="flex justify-center mt-6 animate-fadeInUp delay-200">
            <ol class="inline-flex items-center space-x-2 text-sm">
                <li><a href="home.php" class="text-gray-400 hover:text-accent transition-colors"><i
                            class="fas fa-home"></i></a></li>
                <li><span class="text-gray-600">/</span></li>
                <li><span class="text-accent">Giỏ hàng</span></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Cart Content -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (!empty($cartData['items'])): ?>
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="flex-1">
                    <div class="glass rounded-2xl overflow-hidden">
                        <!-- Header -->
                        <div class="bg-secondary/50 px-6 py-4 border-b border-white/10">
                            <div class="flex items-center justify-between">
                                <h2 class="text-lg font-bold text-white">
                                    <i class="fas fa-car mr-2 text-accent"></i>
                                    Xe trong giỏ (<?= count($cartData['items']) ?>)
                                </h2>
                                <button type="button" class="js-clear-cart text-red-400 hover:text-red-300 text-sm font-medium transition-colors">
                                    <i class="fas fa-trash mr-1"></i>Xóa tất cả
                                </button>
                            </div>
                        </div>

                        <!-- Items -->
                        <div class="divide-y divide-white/10">
                            <?php foreach ($cartData['items'] as $item): ?>
                                <div class="p-6 flex flex-col md:flex-row gap-6 group hover:bg-white/5 transition-colors"
                                    id="cart-item-<?= $item['id'] ?>">
                                    <!-- Image -->
                                    <div class="w-full md:w-48 h-36 rounded-xl overflow-hidden flex-shrink-0">
                                        <img src="<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    </div>

                                    <!-- Info -->
                                    <div class="flex-1">
                                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                                            <div>
                                                <span
                                                    class="text-accent text-sm font-medium"><?= htmlspecialchars($item['brand']) ?></span>
                                                <h3 class="text-white font-bold text-lg mt-1">
                                                    <a href="product.php?id=<?= $item['id'] ?>"
                                                        class="hover:text-accent transition-colors">
                                                        <?= htmlspecialchars($item['name']) ?>
                                                    </a>
                                                </h3>
                                                <p class="text-gray-400 text-sm mt-2">
                                                    <i class="fas fa-check-circle text-green-400 mr-1"></i>Còn hàng
                                                </p>
                                            </div>

                                            <!-- Price -->
                                            <div class="text-right">
                                                <div class="text-2xl font-bold gradient-text">
                                                    <?= number_format($item['price'] / 1000000000, 1) ?> tỷ
                                                </div>
                                                <div class="text-gray-400 text-sm">VNĐ</div>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex items-center justify-between mt-4">
                                            <!-- Quantity -->
                                            <div class="flex items-center space-x-3">
                                                <span class="text-gray-400 text-sm">Số lượng:</span>
                                                <div class="flex items-center border border-white/20 rounded-lg">
                                                    <button type="button" 
                                                            class="js-update-qty w-10 h-10 flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition-colors rounded-l-lg"
                                                            data-id="<?= $item['id'] ?>" 
                                                            data-action="decrease">
                                                        <i class="fas fa-minus text-sm"></i>
                                                    </button>
                                                    
                                                    <input type="number" value="<?= $item['quantity'] ?>" min="1" readonly
                                                        class="w-14 h-10 bg-transparent text-center text-white font-medium border-x border-white/20 focus:outline-none cursor-default"
                                                        id="qty-<?= $item['id'] ?>">
                                                        
                                                    <button type="button" 
                                                            class="js-update-qty w-10 h-10 flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition-colors rounded-r-lg"
                                                            data-id="<?= $item['id'] ?>" 
                                                            data-action="increase">
                                                        <i class="fas fa-plus text-sm"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Remove -->
                                            <button type="button" 
                                                    class="js-remove-item flex items-center space-x-2 text-red-400 hover:text-red-300 transition-colors"
                                                    data-id="<?= $item['id'] ?>">
                                                <i class="fas fa-trash"></i>
                                                <span class="text-sm font-medium">Xóa</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Continue Shopping -->
                    <div class="mt-6">
                        <a href="category.php"
                            class="inline-flex items-center text-accent hover:text-gold transition-colors font-medium">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Tiếp tục mua sắm
                        </a>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:w-96">
                    <div class="glass rounded-2xl p-6 sticky top-28">
                        <h2 class="text-lg font-bold text-white mb-6 flex items-center">
                            <i class="fas fa-receipt mr-2 text-accent"></i>
                            Tóm tắt đơn hàng
                        </h2>

                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-400">
                                <span>Tạm tính</span>
                                <span
                                    class="text-white font-medium"><?= number_format($cartData['subtotal'] / 1000000000, 1) ?>
                                    tỷ</span>
                            </div>
                            <div class="flex justify-between text-gray-400">
                                <span>Phí vận chuyển</span>
                                <span class="text-green-400 font-medium">Miễn phí</span>
                            </div>
                            <div class="flex justify-between text-gray-400">
                                <span>Thuế VAT (10%)</span>
                                <span
                                    class="text-white font-medium"><?= number_format($cartData['subtotal'] * 0.1 / 1000000000, 2) ?>
                                    tỷ</span>
                            </div>
                        </div>

                        <div class="border-t border-white/10 pt-4 mb-6">
                            <div class="flex justify-between items-center">
                                <span class="text-white font-bold text-lg">Tổng cộng</span>
                                <div class="text-right">
                                    <div class="text-2xl font-bold gradient-text">
                                        <?= number_format($cartData['total'] * 1.1 / 1000000000, 1) ?> tỷ
                                    </div>
                                    <div class="text-gray-400 text-sm">VNĐ (đã gồm VAT)</div>
                                </div>
                            </div>
                        </div>

                        <!-- Promo Code -->
                        <div class="mb-6">
                            <label class="block text-gray-400 text-sm mb-2">Mã giảm giá</label>
                            <div class="flex space-x-2">
                                <input type="text" placeholder="Nhập mã giảm giá"
                                    class="flex-1 bg-secondary border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                                <button
                                    class="px-4 py-3 bg-white/10 text-white rounded-lg hover:bg-white/20 transition-colors font-medium">
                                    Áp dụng
                                </button>
                            </div>
                        </div>

                        <!-- Checkout Button -->
                        <a href="checkout.php"
                            class="block w-full py-4 bg-gradient-to-r from-accent to-gold text-primary font-bold rounded-xl text-center hover:shadow-lg hover:shadow-accent/30 transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-lock mr-2"></i>Tiến hành thanh toán
                        </a>

                        <!-- Trust badges -->
                        <div class="mt-6 flex items-center justify-center space-x-4 text-gray-400 text-sm">
                            <span><i class="fas fa-shield-alt mr-1"></i>Bảo mật</span>
                            <span><i class="fas fa-truck mr-1"></i>Giao hàng tận nơi</span>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- Empty Cart -->
            <div class="text-center py-20">
                <div class="w-32 h-32 bg-secondary rounded-full flex items-center justify-center mx-auto mb-8">
                    <i class="fas fa-shopping-cart text-5xl text-gray-600"></i>
                </div>
                <h2 class="text-2xl font-bold text-white mb-4">Giỏ hàng trống</h2>
                <p class="text-gray-400 mb-8 max-w-md mx-auto">
                    Bạn chưa có sản phẩm nào trong giỏ hàng. Hãy khám phá các mẫu xe cao cấp của chúng tôi.
                </p>
                <a href="category.php"
                    class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-accent to-gold text-primary font-bold rounded-xl hover:shadow-lg hover:shadow-accent/30 transition-all duration-300">
                    <i class="fas fa-car mr-2"></i>Khám phá xe ngay
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Recommended Cars -->
<section class="py-12 bg-secondary/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-white mb-8 flex items-center">
            <span class="w-10 h-1 bg-accent mr-4"></span>
            Có thể bạn quan tâm
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            // Simple recommendation logic (random or static)
            // Keeping the static list for consistency with previous file
            $recommended = [
                ['id' => 3, 'name' => 'Porsche 911 Carrera', 'brand' => 'Porsche', 'price' => 8500000000, 'image' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=400&q=80'],
                ['id' => 4, 'name' => 'Audi RS7 Sportback', 'brand' => 'Audi', 'price' => 6200000000, 'image' => 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=400&q=80'],
                ['id' => 5, 'name' => 'Range Rover Sport', 'brand' => 'Land Rover', 'price' => 7800000000, 'image' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=400&q=80'],
                ['id' => 6, 'name' => 'Ferrari Roma', 'brand' => 'Ferrari', 'price' => 18000000000, 'image' => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=400&q=80'],
            ];

            foreach ($recommended as $car):
                ?>
                <a href="product.php?id=<?= $car['id'] ?>"
                    class="car-card group bg-secondary rounded-2xl overflow-hidden shadow-lg">
                    <div class="relative overflow-hidden aspect-[4/3]">
                        <img src="<?= $car['image'] ?>" alt="<?= htmlspecialchars($car['name']) ?>"
                            class="car-image w-full h-full object-cover">
                    </div>
                    <div class="p-4">
                        <span class="text-accent text-sm font-medium"><?= htmlspecialchars($car['brand']) ?></span>
                        <h3 class="text-white font-bold mt-1 group-hover:text-accent transition-colors truncate">
                            <?= htmlspecialchars($car['name']) ?>
                        </h3>
                        <div class="flex items-center justify-between mt-3">
                            <span
                                class="text-lg font-bold gradient-text"><?= number_format($car['price'] / 1000000000, 1) ?>
                                tỷ</span>
                            <button type="button" class="js-add-to-cart w-10 h-10 bg-accent/20 rounded-full flex items-center justify-center text-accent hover:bg-accent hover:text-primary transition-all duration-300"
                                    data-id="<?= $car['id'] ?>">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const CartManager = {
            init: function() {
                this.bindEvents();
            },

            bindEvents: function() {
                // Remove Single Item
                document.body.addEventListener('click', (e) => {
                    const btn = e.target.closest('.js-remove-item');
                    if (btn) {
                        e.preventDefault();
                        this.handleRemove(btn);
                    }
                });

                // Clear Cart
                document.body.addEventListener('click', (e) => {
                    const btn = e.target.closest('.js-clear-cart');
                    if (btn) {
                        e.preventDefault();
                        this.handleClear(btn);
                    }
                });

                // Update Quantity
                document.body.addEventListener('click', (e) => {
                    const btn = e.target.closest('.js-update-qty');
                    if (btn) {
                        e.preventDefault();
                        this.handleUpdateQuantity(btn);
                    }
                });

                // Add To Cart (Recommended)
                document.body.addEventListener('click', (e) => {
                    const btn = e.target.closest('.js-add-to-cart');
                    if (btn) {
                        e.preventDefault(); // Stop link navigation if strict
                        // In the recommended loop, the button is inside an <a> tag. 
                        // We need to stop propagation to prevent navigation.
                        e.stopPropagation(); 
                        this.handleAddToCart(btn);
                    }
                });
            },

            handleRemove: function(btn) {
                const productId = btn.dataset.id;
                if (!productId) return;

                if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
                    this.setLoading(btn, true);
                    this.apiRequest('remove', { product_id: productId })
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            } else {
                                alert(data.message || 'Lỗi không xác định');
                                this.setLoading(btn, false);
                            }
                        })
                        .catch(() => this.setLoading(btn, false));
                }
            },

            handleClear: function(btn) {
                if (confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')) {
                    this.setLoading(btn, true);
                    this.apiRequest('clear', {})
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            } else {
                                alert(data.message);
                                this.setLoading(btn, false);
                            }
                        })
                        .catch(() => this.setLoading(btn, false));
                }
            },

            handleUpdateQuantity: function(btn) {
                const productId = btn.dataset.id;
                const action = btn.dataset.action; // increase or decrease
                const input = document.getElementById(`qty-${productId}`);
                
                if (!input) return;

                let currentQty = parseInt(input.value) || 1;
                let newQty = action === 'increase' ? currentQty + 1 : currentQty - 1;

                if (newQty < 1) return; // Or handle as remove if desired, but blocking < 1 is safer for now

                // Optimistic update (optional, but let's stick to safe reload for consistency with total price)
                // For a faster feeling app, we'd update DOM immediately, but since we need PHP to calc totals (VAT, Formatting),
                // reload is the reliable choice for this architecture.
                
                // Show global loading state or button loading
                // Disabling inputs to prevent rapid clicking
                btn.disabled = true;
                
                this.apiRequest('update', { product_id: productId, quantity: newQty })
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert(data.message);
                            btn.disabled = false;
                        }
                    })
                    .catch(() => btn.disabled = false);
            },

            handleAddToCart: function(btn) {
                 const productId = btn.dataset.id;
                 this.setLoading(btn, true);
                 
                 this.apiRequest('add', { product_id: productId, quantity: 1 })
                    .then(data => {
                        if (data.success) {
                             alert('Đã thêm sản phẩm vào giỏ!');
                             location.reload();
                        } else {
                            alert(data.message);
                            this.setLoading(btn, false);
                        }
                    })
                    .catch(() => this.setLoading(btn, false));
            },

            apiRequest: function(action, data) {
                const formData = new URLSearchParams();
                for (const key in data) {
                    formData.append(key, data[key]);
                }

                return fetch(`cart.php?action=${action}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: formData
                })
                .then(response => {
                    if (!response.ok) throw new Error('Network error');
                    return response.json();
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    alert('Có lỗi kết nối xảy ra. Vui lòng thử lại.');
                    throw error;
                });
            },

            setLoading: function(btn, isLoading) {
                if (isLoading) {
                    btn.dataset.originalContent = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    btn.disabled = true;
                } else {
                    if (btn.dataset.originalContent) {
                        btn.innerHTML = btn.dataset.originalContent;
                    }
                    btn.disabled = false;
                }
            }
        };

        CartManager.init();
    });
</script>

<?php include __DIR__ . '/footer.php'; ?>