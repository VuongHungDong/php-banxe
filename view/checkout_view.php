<?php include __DIR__ . '/header.php'; ?>

<?php
// Dữ liệu mẫu
$defaultCartData = [
    'items' => [
        ['id' => 1, 'name' => 'Mercedes-Benz S-Class 2024', 'brand' => 'Mercedes-Benz', 'price' => 5500000000, 'image' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=200&q=80', 'quantity' => 1],
    ],
    'subtotal' => 5500000000,
    'total' => 5500000000
];

$cartData = !empty($cartDetails['items']) ? $cartDetails : $defaultCartData;
$currentUser = $currentUser ?? null;
?>

<!-- Page Header -->
<section class="relative py-12 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-primary via-secondary to-primary"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Progress Steps -->
        <div class="flex justify-center mb-8">
            <div class="flex items-center space-x-4 md:space-x-8">
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 bg-accent rounded-full flex items-center justify-center text-primary font-bold">
                        <i class="fas fa-check"></i>
                    </div>
                    <span class="ml-2 text-accent font-medium hidden sm:block">Giỏ hàng</span>
                </div>
                <div class="w-12 h-0.5 bg-accent"></div>
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 bg-accent rounded-full flex items-center justify-center text-primary font-bold">
                        2</div>
                    <span class="ml-2 text-white font-medium hidden sm:block">Thanh toán</span>
                </div>
                <div class="w-12 h-0.5 bg-white/20"></div>
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-gray-400 font-bold">
                        3</div>
                    <span class="ml-2 text-gray-400 font-medium hidden sm:block">Hoàn tất</span>
                </div>
            </div>
        </div>

        <div class="text-center">
            <h1 class="text-3xl md:text-4xl font-bold text-white animate-fadeInUp">
                Thông Tin <span class="gradient-text">Thanh Toán</span>
            </h1>
        </div>
    </div>
</section>

<!-- Checkout Content -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (isset($error)): ?>
            <div class="mb-6 p-4 bg-red-500/20 border border-red-500/50 rounded-xl text-red-400">
                <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
            <div class="mb-6 p-4 bg-green-500/20 border border-green-500/50 rounded-xl text-green-400">
                <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form action="checkout.php" method="POST" id="checkoutForm">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Customer Information -->
                <div class="flex-1 space-y-6">
                    <!-- Contact Info -->
                    <div class="glass rounded-2xl p-6">
                        <h2 class="text-lg font-bold text-white mb-6 flex items-center">
                            <div class="w-10 h-10 bg-accent/20 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-user text-accent"></i>
                            </div>
                            Thông tin liên hệ
                        </h2>

                        <?php if (!$currentUser): ?>
                            <div class="mb-6 p-4 bg-accent/10 border border-accent/30 rounded-xl">
                                <p class="text-gray-300">
                                    Đã có tài khoản?
                                    <a href="login.php?redirect=checkout"
                                        class="text-accent hover:text-gold font-medium">Đăng nhập</a>
                                    để thanh toán nhanh hơn.
                                </p>
                            </div>
                        <?php endif; ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-gray-400 text-sm mb-2">Họ và tên *</label>
                                <input type="text" name="fullname" required
                                    value="<?= htmlspecialchars($currentUser['fullname'] ?? '') ?>"
                                    placeholder="Nguyễn Văn A"
                                    class="w-full bg-secondary border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 transition-all">
                            </div>
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">Email *</label>
                                <input type="email" name="email" required
                                    value="<?= htmlspecialchars($currentUser['email'] ?? '') ?>"
                                    placeholder="email@example.com"
                                    class="w-full bg-secondary border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 transition-all">
                            </div>
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">Số điện thoại *</label>
                                <input type="tel" name="phone" required
                                    value="<?= htmlspecialchars($currentUser['phone'] ?? '') ?>"
                                    placeholder="0123 456 789"
                                    class="w-full bg-secondary border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 transition-all">
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="glass rounded-2xl p-6">
                        <h2 class="text-lg font-bold text-white mb-6 flex items-center">
                            <div class="w-10 h-10 bg-accent/20 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-map-marker-alt text-accent"></i>
                            </div>
                            Địa chỉ nhận xe
                        </h2>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">Địa chỉ chi tiết *</label>
                                <input type="text" name="address" required
                                    value="<?= htmlspecialchars($currentUser['address'] ?? '') ?>"
                                    placeholder="Số nhà, tên đường"
                                    class="w-full bg-secondary border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 transition-all">
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-gray-400 text-sm mb-2">Tỉnh/Thành phố *</label>
                                    <select name="city" required
                                        class="w-full bg-secondary border border-white/10 rounded-xl px-4 py-3 text-white focus:border-accent focus:outline-none transition-all">
                                        <option value="">Chọn tỉnh/thành</option>
                                        <option value="HCM">TP. Hồ Chí Minh</option>
                                        <option value="HN">Hà Nội</option>
                                        <option value="DN">Đà Nẵng</option>
                                        <option value="HP">Hải Phòng</option>
                                        <option value="CT">Cần Thơ</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-sm mb-2">Quận/Huyện *</label>
                                    <select name="district" required
                                        class="w-full bg-secondary border border-white/10 rounded-xl px-4 py-3 text-white focus:border-accent focus:outline-none transition-all">
                                        <option value="">Chọn quận/huyện</option>
                                        <option value="Q1">Quận 1</option>
                                        <option value="Q2">Quận 2</option>
                                        <option value="Q7">Quận 7</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-sm mb-2">Phường/Xã *</label>
                                    <select name="ward" required
                                        class="w-full bg-secondary border border-white/10 rounded-xl px-4 py-3 text-white focus:border-accent focus:outline-none transition-all">
                                        <option value="">Chọn phường/xã</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">Ghi chú (tùy chọn)</label>
                                <textarea name="note" rows="3"
                                    placeholder="Ghi chú về đơn hàng hoặc yêu cầu đặc biệt..."
                                    class="w-full bg-secondary border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 transition-all resize-none"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="glass rounded-2xl p-6">
                        <h2 class="text-lg font-bold text-white mb-6 flex items-center">
                            <div class="w-10 h-10 bg-accent/20 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-credit-card text-accent"></i>
                            </div>
                            Phương thức thanh toán
                        </h2>

                        <div class="space-y-3">
                            <label
                                class="flex items-center p-4 border border-white/10 rounded-xl cursor-pointer hover:border-accent/50 transition-colors group">
                                <input type="radio" name="payment_method" value="bank_transfer" checked
                                    class="w-5 h-5 accent-accent">
                                <div class="ml-4 flex-1">
                                    <div class="flex items-center">
                                        <i class="fas fa-university text-accent mr-3"></i>
                                        <span class="text-white font-medium">Chuyển khoản ngân hàng</span>
                                    </div>
                                    <p class="text-gray-400 text-sm mt-1">Chuyển khoản trực tiếp đến tài khoản công ty
                                    </p>
                                </div>
                            </label>

                            <label
                                class="flex items-center p-4 border border-white/10 rounded-xl cursor-pointer hover:border-accent/50 transition-colors group">
                                <input type="radio" name="payment_method" value="installment"
                                    class="w-5 h-5 accent-accent">
                                <div class="ml-4 flex-1">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar-alt text-accent mr-3"></i>
                                        <span class="text-white font-medium">Trả góp</span>
                                        <span
                                            class="ml-2 px-2 py-0.5 bg-green-500/20 text-green-400 text-xs rounded-full">Phổ
                                            biến</span>
                                    </div>
                                    <p class="text-gray-400 text-sm mt-1">Hỗ trợ trả góp 0% lãi suất qua ngân hàng đối
                                        tác</p>
                                </div>
                            </label>

                            <label
                                class="flex items-center p-4 border border-white/10 rounded-xl cursor-pointer hover:border-accent/50 transition-colors group">
                                <input type="radio" name="payment_method" value="cod" class="w-5 h-5 accent-accent">
                                <div class="ml-4 flex-1">
                                    <div class="flex items-center">
                                        <i class="fas fa-hand-holding-usd text-accent mr-3"></i>
                                        <span class="text-white font-medium">Thanh toán khi nhận xe</span>
                                    </div>
                                    <p class="text-gray-400 text-sm mt-1">Đặt cọc 10% - Thanh toán phần còn lại khi nhận
                                        xe</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:w-96">
                    <div class="glass rounded-2xl p-6 sticky top-28">
                        <h2 class="text-lg font-bold text-white mb-6 flex items-center">
                            <i class="fas fa-shopping-bag mr-2 text-accent"></i>
                            Đơn hàng của bạn
                        </h2>

                        <!-- Items -->
                        <div class="space-y-4 mb-6 max-h-64 overflow-y-auto">
                            <?php foreach ($cartData['items'] as $item): ?>
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0">
                                        <img src="<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>"
                                            class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-white font-medium text-sm truncate">
                                            <?= htmlspecialchars($item['name']) ?></h4>
                                        <p class="text-gray-400 text-xs">SL: <?= $item['quantity'] ?></p>
                                    </div>
                                    <div class="text-right">
                                        <span
                                            class="text-accent font-bold"><?= number_format($item['price'] / 1000000000, 1) ?>
                                            tỷ</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="border-t border-white/10 pt-4 space-y-3">
                            <div class="flex justify-between text-gray-400">
                                <span>Tạm tính</span>
                                <span class="text-white"><?= number_format($cartData['subtotal'] / 1000000000, 1) ?>
                                    tỷ</span>
                            </div>
                            <div class="flex justify-between text-gray-400">
                                <span>Phí đăng ký xe</span>
                                <span class="text-white">Liên hệ</span>
                            </div>
                            <div class="flex justify-between text-gray-400">
                                <span>VAT (10%)</span>
                                <span
                                    class="text-white"><?= number_format($cartData['subtotal'] * 0.1 / 1000000000, 2) ?>
                                    tỷ</span>
                            </div>
                        </div>

                        <div class="border-t border-white/10 mt-4 pt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-white font-bold text-lg">Tổng thanh toán</span>
                                <span
                                    class="text-2xl font-bold gradient-text"><?= number_format($cartData['total'] * 1.1 / 1000000000, 1) ?>
                                    tỷ</span>
                            </div>
                        </div>

                        <!-- Terms -->
                        <div class="mt-6">
                            <label class="flex items-start space-x-3 cursor-pointer">
                                <input type="checkbox" name="agree_terms" required class="w-5 h-5 mt-0.5 accent-accent">
                                <span class="text-gray-400 text-sm">
                                    Tôi đồng ý với <a href="#" class="text-accent hover:text-gold">Điều khoản dịch
                                        vụ</a>
                                    và <a href="#" class="text-accent hover:text-gold">Chính sách bảo mật</a>
                                </span>
                            </label>
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                            class="w-full mt-6 py-4 bg-gradient-to-r from-accent to-gold text-primary font-bold rounded-xl hover:shadow-lg hover:shadow-accent/30 transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-check-circle mr-2"></i>Xác nhận đặt hàng
                        </button>

                        <p class="text-gray-500 text-xs text-center mt-4">
                            <i class="fas fa-lock mr-1"></i>
                            Thông tin của bạn được bảo mật tuyệt đối
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    // Location Data (Simplified for major cities)
    const locationData = {
        'HCM': {
            'Q1': ['Phường Bến Nghé', 'Phường Bến Thành', 'Phường Đa Kao', 'Phường Tân Định'],
            'Q2': ['Phường Thảo Điền', 'Phường An Phú', 'Phường Bình An', 'Phường Thủ Thiêm'],
            'Q7': ['Phường Tân Phong', 'Phường Tân Phú', 'Phường Phú Mỹ', 'Phường Tân Hưng'],
            'Q3': ['Phường Võ Thị Sáu', 'Phường 1', 'Phường 2', 'Phường 3'],
            'QBinhThanh': ['Phường 1', 'Phường 2', 'Phường 3', 'Phường 25']
        },
        'HN': {
            'QHK': ['Phường Hàng Bạc', 'Phường Hàng Gai', 'Phường Tràng Tiền', 'Phường Lý Thái Tổ'],
            'QBD': ['Phường Điện Biên', 'Phường Đội Cấn', 'Phường Giảng Võ', 'Phường Kim Mã'],
            'QCG': ['Phường Dịch Vọng', 'Phường Yên Hòa', 'Phường Trung Hòa', 'Phường Mai Dịch']
        },
        'DN': {
            'QHaiChau': ['Phường Hải Châu 1', 'Phường Hải Châu 2', 'Phường Thạch Thang'],
            'QSonTra': ['Phường An Hải Bắc', 'Phường An Hải Đông', 'Phường Phước Mỹ']
        }
    };

    const districtData = {
        'HCM': [
            { value: 'Q1', text: 'Quận 1' },
            { value: 'Q2', text: 'Quận 2 (TP. Thủ Đức)' },
            { value: 'Q3', text: 'Quận 3' },
            { value: 'Q7', text: 'Quận 7' },
            { value: 'QBinhThanh', text: 'Quận Bình Thạnh' }
        ],
        'HN': [
            { value: 'QHK', text: 'Quận Hoàn Kiếm' },
            { value: 'QBD', text: 'Quận Ba Đình' },
            { value: 'QCG', text: 'Quận Cầu Giấy' }
        ],
        'DN': [
            { value: 'QHaiChau', text: 'Quận Hải Châu' },
            { value: 'QSonTra', text: 'Quận Sơn Trà' }
        ]
    };

    document.addEventListener('DOMContentLoaded', function () {
        const citySelect = document.querySelector('select[name="city"]');
        const districtSelect = document.querySelector('select[name="district"]');
        const wardSelect = document.querySelector('select[name="ward"]');

        // Handle City Change
        citySelect.addEventListener('change', function () {
            const city = this.value;

            // Reset District & Ward
            districtSelect.innerHTML = '<option value="">Chọn quận/huyện</option>';
            wardSelect.innerHTML = '<option value="">Chọn phường/xã</option>';

            if (city && districtData[city]) {
                districtData[city].forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.value;
                    option.textContent = item.text;
                    districtSelect.appendChild(option);
                });
            }
        });

        // Handle District Change
        districtSelect.addEventListener('change', function () {
            const city = citySelect.value;
            const district = this.value;

            // Reset Ward
            wardSelect.innerHTML = '<option value="">Chọn phường/xã</option>';

            if (city && district && locationData[city] && locationData[city][district]) {
                locationData[city][district].forEach(ward => {
                    const option = document.createElement('option');
                    option.value = ward;
                    option.textContent = ward;
                    wardSelect.appendChild(option);
                });
            }
        });
    });
</script>

<?php include __DIR__ . '/footer.php'; ?>