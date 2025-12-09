<?php include __DIR__ . '/header.php'; ?>

<?php
// Default product data for display
$defaultProduct = [
    'id' => 1,
    'name' => 'Mercedes-Benz S-Class 2024',
    'brand' => 'Mercedes-Benz',
    'price' => 5500000000,
    'year' => 2024,
    'category_name' => 'Sedan',
    'description' => 'Mercedes-Benz S-Class là mẫu sedan hạng sang flagship của Mercedes-Benz, đại diện cho đỉnh cao của sự sang trọng, công nghệ và hiệu suất. Thế hệ mới nhất mang đến thiết kế thanh lịch, nội thất xa hoa và trang bị những công nghệ tiên tiến nhất của hãng.',
    'mileage' => '0 km',
    'fuel' => 'Xăng',
    'transmission' => 'Tự động 9 cấp',
    'engine' => '3.0L I6 Turbo',
    'horsepower' => '429 hp',
    'color' => 'Đen Obsidian',
    'seats' => '5',
    'drivetrain' => '4MATIC (AWD)',
];

$displayProduct = !empty($product) ? $product : $defaultProduct;

$defaultImages = [
    'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&q=80',
    'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?w=800&q=80',
    'https://images.unsplash.com/photo-1619767886558-efdc259cde1a?w=800&q=80',
    'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=800&q=80',
];

$displayImages = !empty($images) ? array_column($images, 'image_url') : $defaultImages;
?>

<!-- Breadcrumb -->
<div class="bg-secondary/50 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="home.php" class="text-gray-400 hover:text-accent transition-colors">
                <i class="fas fa-home"></i>
            </a>
            <span class="text-gray-600">/</span>
            <a href="category.php" class="text-gray-400 hover:text-accent transition-colors">Danh mục</a>
            <span class="text-gray-600">/</span>
            <a href="category.php?id=<?= $displayProduct['category_id'] ?? 1 ?>"
                class="text-gray-400 hover:text-accent transition-colors">
                <?= htmlspecialchars($displayProduct['category_name']) ?>
            </a>
            <span class="text-gray-600">/</span>
            <span class="text-accent"><?= htmlspecialchars($displayProduct['name']) ?></span>
        </nav>
    </div>
</div>

<!-- Product Section -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Image Gallery -->
            <div class="space-y-4 animate-fadeInLeft">
                <!-- Main Image -->
                <div class="relative overflow-hidden rounded-3xl bg-secondary aspect-[4/3]">
                    <img id="mainImage" src="<?= $displayImages[0] ?>"
                        alt="<?= htmlspecialchars($displayProduct['name']) ?>"
                        class="w-full h-full object-cover transition-all duration-500">

                    <!-- Navigation arrows -->
                    <button id="prevBtn"
                        class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-accent hover:text-primary transition-all duration-300">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button id="nextBtn"
                        class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-accent hover:text-primary transition-all duration-300">
                        <i class="fas fa-chevron-right"></i>
                    </button>

                    <!-- Image counter -->
                    <div
                        class="absolute bottom-4 left-1/2 -translate-x-1/2 px-4 py-2 bg-black/50 backdrop-blur-sm rounded-full text-white text-sm">
                        <span id="currentIndex">1</span> / <?= count($displayImages) ?>
                    </div>

                    <!-- Zoom button -->
                    <button
                        class="absolute top-4 right-4 w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-accent hover:text-primary transition-all duration-300">
                        <i class="fas fa-expand"></i>
                    </button>
                </div>

                <!-- Thumbnails -->
                <div class="flex space-x-3 overflow-x-auto pb-2" id="thumbnails">
                    <?php foreach ($displayImages as $index => $img): ?>
                        <button
                            class="flex-shrink-0 w-24 h-20 rounded-xl overflow-hidden border-2 transition-all duration-300 <?= $index === 0 ? 'border-accent' : 'border-transparent hover:border-white/30' ?>"
                            data-index="<?= $index ?>" onclick="changeImage(<?= $index ?>)">
                            <img src="<?= $img ?>" alt="Thumbnail <?= $index + 1 ?>" class="w-full h-full object-cover">
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div class="space-y-6 animate-fadeInRight">
                <!-- Brand & Category -->
                <div class="flex items-center space-x-4">
                    <span class="px-4 py-2 bg-accent/20 text-accent rounded-full text-sm font-medium">
                        <?= htmlspecialchars($displayProduct['brand']) ?>
                    </span>
                    <span class="px-4 py-2 bg-white/10 text-gray-300 rounded-full text-sm">
                        <?= htmlspecialchars($displayProduct['category_name']) ?>
                    </span>
                </div>

                <!-- Title -->
                <h1 class="text-3xl md:text-4xl font-bold text-white">
                    <?= htmlspecialchars($displayProduct['name']) ?>
                </h1>

                <!-- Price -->
                <div class="flex items-baseline space-x-4">
                    <span class="text-4xl font-bold gradient-text">
                        <?= number_format($displayProduct['price'] / 1000000000, 1) ?> tỷ
                    </span>
                    <span class="text-gray-400 text-lg">VNĐ</span>
                </div>

                <!-- Quick Specs -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 py-6 border-y border-white/10">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-calendar text-accent"></i>
                        </div>
                        <div class="text-gray-400 text-xs mb-1">Năm SX</div>
                        <div class="text-white font-bold"><?= $displayProduct['year'] ?></div>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-tachometer-alt text-accent"></i>
                        </div>
                        <div class="text-gray-400 text-xs mb-1">Số km</div>
                        <div class="text-white font-bold"><?= $displayProduct['mileage'] ?? '0 km' ?></div>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-gas-pump text-accent"></i>
                        </div>
                        <div class="text-gray-400 text-xs mb-1">Nhiên liệu</div>
                        <div class="text-white font-bold"><?= $displayProduct['fuel'] ?? 'Xăng' ?></div>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-cogs text-accent"></i>
                        </div>
                        <div class="text-gray-400 text-xs mb-1">Hộp số</div>
                        <div class="text-white font-bold text-sm"><?= $displayProduct['transmission'] ?? 'Tự động' ?>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-white font-bold mb-3">Mô tả</h3>
                    <p class="text-gray-400 leading-relaxed">
                        <?= htmlspecialchars($displayProduct['description'] ?? 'Liên hệ để biết thêm chi tiết về xe.') ?>
                    </p>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="tel:0123456789"
                        class="flex-1 py-4 bg-white/10 border border-white/20 text-white font-bold rounded-xl text-center hover:bg-white/20 transition-all duration-300">
                        <i class="fas fa-phone mr-2"></i>Liên hệ
                    </a>
                    <button onclick="addToCart(<?= $displayProduct['id'] ?>)"
                        class="flex-[2] py-4 bg-gradient-to-r from-accent to-gold text-primary font-bold rounded-xl hover:shadow-lg hover:shadow-accent/30 transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-cart-plus mr-2"></i>Thêm vào giỏ hàng
                    </button>
                    <button
                        class="flex-1 py-4 bg-white/10 border border-white/20 text-white font-bold rounded-xl hover:bg-white/20 transition-all duration-300">
                        <i class="fas fa-heart mr-2"></i>Yêu thích
                    </button>
                    <button
                        class="w-14 h-14 bg-white/10 border border-white/20 rounded-xl flex items-center justify-center text-white hover:bg-white/20 transition-all duration-300">
                        <i class="fas fa-share-alt"></i>
                    </button>
                </div>

                <!-- Dealer Info -->
                <div class="glass rounded-2xl p-6">
                    <div class="flex items-center space-x-4">
                        <div
                            class="w-16 h-16 bg-gradient-to-br from-accent to-gold rounded-xl flex items-center justify-center">
                            <i class="fas fa-store text-primary text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-lg">LuxuryCars Showroom</h4>
                            <p class="text-gray-400 text-sm">Đại lý chính hãng - 5 năm kinh nghiệm</p>
                            <div class="flex items-center mt-1">
                                <div class="flex text-accent text-sm">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="text-gray-400 text-sm ml-2">(128 đánh giá)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Specifications -->
<section class="py-12 bg-secondary/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-white mb-8 flex items-center scroll-animate">
            <span class="w-10 h-1 bg-accent mr-4"></span>
            Thông số kỹ thuật
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Engine -->
            <div class="glass rounded-2xl p-6 scroll-animate">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-cog text-accent text-xl"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg">Động cơ</h3>
                </div>
                <ul class="space-y-3">
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Loại động cơ</span>
                        <span class="text-white font-medium"><?= $displayProduct['engine'] ?? '3.0L I6 Turbo' ?></span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Công suất</span>
                        <span class="text-white font-medium"><?= $displayProduct['horsepower'] ?? '429 hp' ?></span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Hộp số</span>
                        <span
                            class="text-white font-medium"><?= $displayProduct['transmission'] ?? 'Tự động 9 cấp' ?></span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Dẫn động</span>
                        <span
                            class="text-white font-medium"><?= $displayProduct['drivetrain'] ?? '4MATIC (AWD)' ?></span>
                    </li>
                </ul>
            </div>

            <!-- Exterior -->
            <div class="glass rounded-2xl p-6 scroll-animate" style="animation-delay: 0.1s">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-car text-accent text-xl"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg">Ngoại thất</h3>
                </div>
                <ul class="space-y-3">
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Màu ngoại thất</span>
                        <span class="text-white font-medium"><?= $displayProduct['color'] ?? 'Đen Obsidian' ?></span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Kiểu thân xe</span>
                        <span class="text-white font-medium"><?= $displayProduct['category_name'] ?? 'Sedan' ?></span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Số cửa</span>
                        <span class="text-white font-medium">4 cửa</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Đèn pha</span>
                        <span class="text-white font-medium">LED Matrix</span>
                    </li>
                </ul>
            </div>

            <!-- Interior -->
            <div class="glass rounded-2xl p-6 scroll-animate" style="animation-delay: 0.2s">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-couch text-accent text-xl"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg">Nội thất</h3>
                </div>
                <ul class="space-y-3">
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Số chỗ ngồi</span>
                        <span class="text-white font-medium"><?= $displayProduct['seats'] ?? '5' ?> chỗ</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Chất liệu ghế</span>
                        <span class="text-white font-medium">Da Nappa</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Màn hình</span>
                        <span class="text-white font-medium">12.8 inch OLED</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Âm thanh</span>
                        <span class="text-white font-medium">Burmester 4D</span>
                    </li>
                </ul>
            </div>

            <!-- Safety -->
            <div class="glass rounded-2xl p-6 scroll-animate" style="animation-delay: 0.3s">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-shield-alt text-accent text-xl"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg">An toàn</h3>
                </div>
                <ul class="space-y-3">
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Túi khí</span>
                        <span class="text-white font-medium">10 túi khí</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Phanh ABS</span>
                        <span class="text-white font-medium">Có</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Cảm biến</span>
                        <span class="text-white font-medium">360°</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Hỗ trợ lái</span>
                        <span class="text-white font-medium">Level 3</span>
                    </li>
                </ul>
            </div>

            <!-- Comfort -->
            <div class="glass rounded-2xl p-6 scroll-animate" style="animation-delay: 0.4s">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-spa text-accent text-xl"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg">Tiện nghi</h3>
                </div>
                <ul class="space-y-3">
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Điều hòa</span>
                        <span class="text-white font-medium">4 vùng</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Cửa sổ trời</span>
                        <span class="text-white font-medium">Panoramic</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Ghế massage</span>
                        <span class="text-white font-medium">Có</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Sạc không dây</span>
                        <span class="text-white font-medium">Có</span>
                    </li>
                </ul>
            </div>

            <!-- Warranty -->
            <div class="glass rounded-2xl p-6 scroll-animate" style="animation-delay: 0.5s">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-accent/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-certificate text-accent text-xl"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg">Bảo hành</h3>
                </div>
                <ul class="space-y-3">
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Bảo hành xe</span>
                        <span class="text-white font-medium">3 năm</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Bảo hành km</span>
                        <span class="text-white font-medium">Không giới hạn</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Bảo dưỡng</span>
                        <span class="text-white font-medium">5 năm miễn phí</span>
                    </li>
                    <li class="flex justify-between text-sm">
                        <span class="text-gray-400">Hỗ trợ đường</span>
                        <span class="text-white font-medium">24/7</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Related Cars -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-white flex items-center scroll-animate">
                <span class="w-10 h-1 bg-accent mr-4"></span>
                Xe tương tự
            </h2>
            <a href="category.php?id=<?= $displayProduct['category_id'] ?? 1 ?>"
                class="text-accent hover:text-gold transition-colors font-medium scroll-animate">
                Xem tất cả <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $defaultRelated = [
                ['id' => 2, 'name' => 'BMW 7 Series 2024', 'brand' => 'BMW', 'price' => 4800000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500&q=80'],
                ['id' => 3, 'name' => 'Audi A8 L 2024', 'brand' => 'Audi', 'price' => 4500000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=500&q=80'],
                ['id' => 4, 'name' => 'Lexus LS 500h', 'brand' => 'Lexus', 'price' => 5200000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1580274455191-1c62238fa333?w=500&q=80'],
                ['id' => 5, 'name' => 'Porsche Panamera', 'brand' => 'Porsche', 'price' => 6800000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500&q=80'],
            ];

            $displayRelated = !empty($relatedProducts) ? $relatedProducts : $defaultRelated;

            foreach ($displayRelated as $index => $car):
                ?>
                <a href="product.php?id=<?= $car['id'] ?>"
                    class="car-card group bg-secondary rounded-2xl overflow-hidden shadow-lg scroll-animate"
                    style="animation-delay: <?= $index * 0.1 ?>s">
                    <div class="relative overflow-hidden aspect-[4/3]">
                        <img src="<?= $car['image'] ?? 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500&q=80' ?>"
                            alt="<?= htmlspecialchars($car['name']) ?>" class="car-image w-full h-full object-cover">
                    </div>
                    <div class="p-5">
                        <span class="text-accent text-sm font-medium"><?= htmlspecialchars($car['brand']) ?></span>
                        <h3 class="text-white font-bold mt-1 group-hover:text-accent transition-colors">
                            <?= htmlspecialchars($car['name']) ?>
                        </h3>
                        <div class="flex items-center justify-between mt-3">
                            <span
                                class="text-lg font-bold gradient-text"><?= number_format($car['price'] / 1000000000, 1) ?>
                                tỷ</span>
                            <span class="text-gray-400 text-sm"><?= $car['year'] ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-12 bg-gradient-to-r from-accent to-gold">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-primary mb-4">
            Quan tâm đến chiếc xe này?
        </h2>
        <p class="text-primary/80 mb-6">
            Liên hệ ngay để được tư vấn và lái thử miễn phí
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:0123456789"
                class="px-8 py-4 bg-primary text-white font-bold rounded-xl hover:bg-secondary transition-all duration-300">
                <i class="fas fa-phone mr-2"></i>Gọi ngay: 0123 456 789
            </a>
            <a href="#"
                class="px-8 py-4 bg-white text-primary font-bold rounded-xl hover:bg-gray-100 transition-all duration-300">
                <i class="fab fa-whatsapp mr-2"></i>Chat Zalo
            </a>
        </div>
    </div>
</section>

<script>
    // Image gallery
    const images = <?= json_encode($displayImages) ?>;
    let currentIndex = 0;

    const mainImage = document.getElementById('mainImage');
    const currentIndexSpan = document.getElementById('currentIndex');
    const thumbnails = document.querySelectorAll('#thumbnails button');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    function changeImage(index) {
        currentIndex = index;
        mainImage.src = images[index];
        currentIndexSpan.textContent = index + 1;

        // Update thumbnail active state
        thumbnails.forEach((thumb, i) => {
            if (i === index) {
                thumb.classList.add('border-accent');
                thumb.classList.remove('border-transparent');
            } else {
                thumb.classList.remove('border-accent');
                thumb.classList.add('border-transparent');
            }
        });
    }

    prevBtn.addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        changeImage(currentIndex);
    });

    nextBtn.addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % images.length;
        changeImage(currentIndex);
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            changeImage(currentIndex);
        } else if (e.key === 'ArrowRight') {
            currentIndex = (currentIndex + 1) % images.length;
            changeImage(currentIndex);
        }
    });
    // Add to cart
    function addToCart(productId) {
        // Show loading state
        const btn = event.currentTarget;
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Đang xử lý...';
        btn.disabled = true;

        fetch('cart.php?action=add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'product_id=' + productId + '&quantity=1'
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success feedback
                    btn.innerHTML = '<i class="fas fa-check mr-2"></i>Đã thêm';
                    btn.classList.remove('from-accent', 'to-gold');
                    btn.classList.add('bg-green-500', 'text-white');

                    // Update cart badge if needed (reload to keep it simple or update DOM)
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    alert('Có lỗi xảy ra: ' + data.message);
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                btn.innerHTML = originalContent;
                btn.disabled = false;
                alert('Có lỗi xảy ra khi kết nối server');
            });
    }
</script>

<?php include __DIR__ . '/footer.php'; ?>