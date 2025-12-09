<?php include __DIR__ . '/header.php'; ?>

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-primary via-secondary to-primary"></div>
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 left-10 w-72 h-72 bg-accent rounded-full filter blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-gold rounded-full filter blur-3xl animate-pulse delay-300"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Content -->
            <div class="space-y-8">
                <div class="animate-fadeInLeft">
                    <span class="inline-block px-4 py-2 bg-accent/20 text-accent rounded-full text-sm font-medium mb-4">
                        <i class="fas fa-star mr-2"></i>Showroom Xe Hơi Cao Cấp #1
                    </span>
                </div>
                
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight animate-fadeInLeft delay-100">
                    Khám Phá 
                    <span class="gradient-text">Đẳng Cấp</span>
                    <br>Của Bạn
                </h1>
                
                <p class="text-xl text-gray-300 leading-relaxed animate-fadeInLeft delay-200">
                    Sở hữu những siêu phẩm xe hơi đẳng cấp thế giới. Trải nghiệm dịch vụ 5 sao và chính sách ưu đãi hấp dẫn.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 animate-fadeInLeft delay-300">
                    <a href="category.php" class="group inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-accent to-gold text-primary font-bold rounded-full hover:shadow-xl hover:shadow-accent/30 transition-all duration-300 transform hover:scale-105">
                        <span>Khám phá ngay</span>
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                    </a>
                    <a href="search.php" class="group inline-flex items-center justify-center px-8 py-4 border-2 border-white/30 text-white font-bold rounded-full hover:bg-white/10 transition-all duration-300">
                        <i class="fas fa-search mr-2"></i>
                        <span>Tìm xe của bạn</span>
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8 animate-fadeInUp delay-400">
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold gradient-text"><?= number_format($stats['total_cars'] ?? 100) ?>+</div>
                        <div class="text-gray-400 text-sm mt-1">Xe có sẵn</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold gradient-text"><?= $stats['total_brands'] ?? 20 ?>+</div>
                        <div class="text-gray-400 text-sm mt-1">Thương hiệu</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold gradient-text">5K+</div>
                        <div class="text-gray-400 text-sm mt-1">Khách hài lòng</div>
                    </div>
                </div>
            </div>
            
            <!-- Hero Image -->
            <div class="relative animate-fadeInRight delay-200">
                <div class="relative z-10">
                    <img src="https://images.unsplash.com/photo-1617531653332-bd46c24f2068?w=800&q=80" 
                         alt="Luxury Car" 
                         class="w-full rounded-3xl shadow-2xl animate-float">
                </div>
                <!-- Decorative elements -->
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-accent to-gold rounded-full opacity-20 blur-2xl"></div>
                <div class="absolute -bottom-10 -left-10 w-60 h-60 bg-gradient-to-br from-accent to-gold rounded-full opacity-10 blur-3xl"></div>
                
                <!-- Floating badge -->
                <div class="absolute -bottom-4 -left-4 glass rounded-2xl p-4 animate-scaleIn delay-500">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-accent to-gold rounded-full flex items-center justify-center">
                            <i class="fas fa-shield-alt text-primary"></i>
                        </div>
                        <div>
                            <div class="text-white font-bold">Bảo hành</div>
                            <div class="text-gray-400 text-sm">Chính hãng 100%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <div class="w-8 h-12 border-2 border-white/30 rounded-full flex items-start justify-center p-2">
            <div class="w-1 h-3 bg-accent rounded-full animate-pulse"></div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-20 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16 scroll-animate">
            <span class="inline-block px-4 py-2 bg-accent/20 text-accent rounded-full text-sm font-medium mb-4">
                <i class="fas fa-th-large mr-2"></i>Danh mục
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                Khám Phá Theo <span class="gradient-text">Danh Mục</span>
            </h2>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Tìm kiếm chiếc xe phù hợp với phong cách và nhu cầu của bạn
            </p>
        </div>
        
        <!-- Categories Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php 
            $defaultCategories = [
                ['name' => 'Sedan', 'icon' => 'fa-car', 'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=400&q=80'],
                ['name' => 'SUV', 'icon' => 'fa-truck-monster', 'image' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=400&q=80'],
                ['name' => 'Sports', 'icon' => 'fa-flag-checkered', 'image' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=400&q=80'],
                ['name' => 'Luxury', 'icon' => 'fa-crown', 'image' => 'https://images.unsplash.com/photo-1563720360172-67b8f3dce741?w=400&q=80'],
                ['name' => 'Electric', 'icon' => 'fa-bolt', 'image' => 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=400&q=80'],
                ['name' => 'Convertible', 'icon' => 'fa-wind', 'image' => 'https://images.unsplash.com/photo-1507136566006-cfc505b114fc?w=400&q=80'],
                ['name' => 'Coupe', 'icon' => 'fa-car-side', 'image' => 'https://images.unsplash.com/photo-1542362567-b07e54358753?w=400&q=80'],
                ['name' => 'Pickup', 'icon' => 'fa-truck-pickup', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=80'],
            ];
            
            $displayCategories = !empty($categories) ? $categories : $defaultCategories;
            
            foreach ($displayCategories as $index => $cat): 
            ?>
            <a href="category.php?id=<?= $cat['id'] ?? $index ?>" 
               class="group relative overflow-hidden rounded-2xl aspect-square scroll-animate"
               style="animation-delay: <?= $index * 0.1 ?>s">
                <img src="<?= $cat['image'] ?? $defaultCategories[$index % count($defaultCategories)]['image'] ?>" 
                     alt="<?= htmlspecialchars($cat['name']) ?>"
                     class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-primary via-primary/50 to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent to-gold rounded-2xl flex items-center justify-center mb-4 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <i class="fas <?= $cat['icon'] ?? $defaultCategories[$index % count($defaultCategories)]['icon'] ?> text-primary text-2xl"></i>
                    </div>
                    <h3 class="text-white font-bold text-lg"><?= htmlspecialchars($cat['name']) ?></h3>
                    <span class="text-accent text-sm mt-2 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                        Xem ngay <i class="fas fa-arrow-right ml-1"></i>
                    </span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Cars Section -->
<section class="py-20 bg-secondary/50 relative overflow-hidden">
    <!-- Background decoration -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-accent/5 rounded-full filter blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-gold/5 rounded-full filter blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-12">
            <div class="text-center md:text-left mb-6 md:mb-0 scroll-animate">
                <span class="inline-block px-4 py-2 bg-accent/20 text-accent rounded-full text-sm font-medium mb-4">
                    <i class="fas fa-fire mr-2"></i>Nổi bật
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">
                    Xe <span class="gradient-text">Nổi Bật</span>
                </h2>
                <p class="text-gray-400">Những chiếc xe được yêu thích nhất</p>
            </div>
            <a href="category.php" class="group inline-flex items-center text-accent hover:text-gold transition-colors scroll-animate">
                <span class="font-medium">Xem tất cả</span>
                <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
            </a>
        </div>
        
        <!-- Cars Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            $defaultFeaturedCars = [
                ['id' => 1, 'name' => 'Mercedes-Benz S-Class', 'brand' => 'Mercedes-Benz', 'price' => 5500000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=600&q=80'],
                ['id' => 2, 'name' => 'BMW 7 Series', 'brand' => 'BMW', 'price' => 4800000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=600&q=80'],
                ['id' => 3, 'name' => 'Porsche 911 Carrera', 'brand' => 'Porsche', 'price' => 8500000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=600&q=80'],
                ['id' => 4, 'name' => 'Audi RS7', 'brand' => 'Audi', 'price' => 6200000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=600&q=80'],
                ['id' => 5, 'name' => 'Lamborghini Huracán', 'brand' => 'Lamborghini', 'price' => 15000000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=600&q=80'],
                ['id' => 6, 'name' => 'Ferrari Roma', 'brand' => 'Ferrari', 'price' => 18000000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=600&q=80'],
            ];
            
            $displayCars = !empty($featuredCars) ? $featuredCars : $defaultFeaturedCars;
            
            foreach ($displayCars as $index => $car): 
            ?>
            <div class="car-card group bg-secondary rounded-3xl overflow-hidden shadow-xl scroll-animate" 
                 style="animation-delay: <?= $index * 0.1 ?>s">
                <!-- Image -->
                <div class="relative overflow-hidden aspect-video">
                    <img src="<?= $car['image'] ?? 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=600&q=80' ?>" 
                         alt="<?= htmlspecialchars($car['name']) ?>"
                         class="car-image w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-secondary via-transparent to-transparent"></div>
                    
                    <!-- Badge -->
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-accent text-primary text-xs font-bold rounded-full">
                            <i class="fas fa-star mr-1"></i>Nổi bật
                        </span>
                    </div>
                    
                    <!-- Quick view -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                        <a href="product.php?id=<?= $car['id'] ?>" 
                           class="px-6 py-3 bg-white/90 text-primary font-bold rounded-full transform scale-90 group-hover:scale-100 transition-all duration-300 hover:bg-accent">
                            <i class="fas fa-eye mr-2"></i>Xem chi tiết
                        </a>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-accent text-sm font-medium"><?= htmlspecialchars($car['brand']) ?></span>
                        <span class="text-gray-400 text-sm"><i class="fas fa-calendar mr-1"></i><?= $car['year'] ?></span>
                    </div>
                    <h3 class="text-white font-bold text-xl mb-4 group-hover:text-accent transition-colors">
                        <?= htmlspecialchars($car['name']) ?>
                    </h3>
                    <div class="flex items-center justify-between">
                        <div class="text-2xl font-bold gradient-text">
                            <?= number_format($car['price'] / 1000000000, 1) ?> tỷ
                        </div>
                        <a href="product.php?id=<?= $car['id'] ?>" 
                           class="w-12 h-12 bg-accent/20 rounded-full flex items-center justify-center text-accent hover:bg-accent hover:text-primary transition-all duration-300">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-20 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <!-- Image -->
            <div class="relative scroll-animate">
                <img src="https://images.unsplash.com/photo-1619767886558-efdc259cde1a?w=800&q=80" 
                     alt="Showroom" 
                     class="w-full rounded-3xl shadow-2xl">
                <div class="absolute -bottom-6 -right-6 glass rounded-2xl p-6 max-w-xs">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="flex -space-x-3">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-10 h-10 rounded-full border-2 border-secondary">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-10 h-10 rounded-full border-2 border-secondary">
                            <img src="https://randomuser.me/api/portraits/men/65.jpg" class="w-10 h-10 rounded-full border-2 border-secondary">
                        </div>
                        <div>
                            <div class="text-white font-bold">5,000+</div>
                            <div class="text-gray-400 text-sm">Khách hàng tin tưởng</div>
                        </div>
                    </div>
                    <div class="flex text-accent">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span class="text-white ml-2 font-medium">4.9/5</span>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="space-y-8 scroll-animate">
                <div>
                    <span class="inline-block px-4 py-2 bg-accent/20 text-accent rounded-full text-sm font-medium mb-4">
                        <i class="fas fa-award mr-2"></i>Tại sao chọn chúng tôi
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                        Trải Nghiệm <span class="gradient-text">Đẳng Cấp</span> Khác Biệt
                    </h2>
                    <p class="text-gray-400 leading-relaxed">
                        LuxuryCars tự hào là showroom xe hơi cao cấp hàng đầu, mang đến trải nghiệm mua sắm xe hoàn hảo với chất lượng dịch vụ 5 sao.
                    </p>
                </div>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4 group">
                        <div class="w-14 h-14 bg-gradient-to-br from-accent to-gold rounded-2xl flex items-center justify-center flex-shrink-0 transform group-hover:rotate-6 transition-transform duration-300">
                            <i class="fas fa-certificate text-primary text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-lg mb-2">Xe Chính Hãng 100%</h4>
                            <p class="text-gray-400">Cam kết tất cả xe đều là xe chính hãng, có đầy đủ giấy tờ và bảo hành.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 group">
                        <div class="w-14 h-14 bg-gradient-to-br from-accent to-gold rounded-2xl flex items-center justify-center flex-shrink-0 transform group-hover:rotate-6 transition-transform duration-300">
                            <i class="fas fa-hand-holding-usd text-primary text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-lg mb-2">Giá Cả Cạnh Tranh</h4>
                            <p class="text-gray-400">Cam kết giá tốt nhất thị trường với nhiều ưu đãi hấp dẫn cho khách hàng.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 group">
                        <div class="w-14 h-14 bg-gradient-to-br from-accent to-gold rounded-2xl flex items-center justify-center flex-shrink-0 transform group-hover:rotate-6 transition-transform duration-300">
                            <i class="fas fa-headset text-primary text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-lg mb-2">Hỗ Trợ 24/7</h4>
                            <p class="text-gray-400">Đội ngũ tư vấn chuyên nghiệp, hỗ trợ khách hàng 24/7 mọi lúc mọi nơi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-accent to-gold opacity-90"></div>
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1920&q=80" 
             alt="Background" 
             class="w-full h-full object-cover opacity-20">
    </div>
    
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-animate">
        <h2 class="text-3xl md:text-5xl font-bold text-primary mb-6">
            Sẵn Sàng Sở Hữu Xe Mơ Ước?
        </h2>
        <p class="text-primary/80 text-lg mb-8 max-w-2xl mx-auto">
            Liên hệ ngay với đội ngũ tư vấn của chúng tôi để nhận báo giá tốt nhất và các ưu đãi đặc biệt.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:0123456789" class="inline-flex items-center justify-center px-8 py-4 bg-primary text-white font-bold rounded-full hover:bg-secondary transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-phone mr-2"></i>0123 456 789
            </a>
            <a href="search.php" class="inline-flex items-center justify-center px-8 py-4 bg-white text-primary font-bold rounded-full hover:bg-gray-100 transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-search mr-2"></i>Tìm xe ngay
            </a>
        </div>
    </div>
</section>

<!-- Latest Cars Section -->
<section class="py-20 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16 scroll-animate">
            <span class="inline-block px-4 py-2 bg-accent/20 text-accent rounded-full text-sm font-medium mb-4">
                <i class="fas fa-clock mr-2"></i>Mới nhất
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                Xe <span class="gradient-text">Mới Về</span>
            </h2>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Cập nhật những mẫu xe mới nhất vừa về showroom
            </p>
        </div>
        
        <!-- Cars Slider -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php 
            $defaultLatestCars = [
                ['id' => 7, 'name' => 'Range Rover Sport', 'brand' => 'Land Rover', 'price' => 7800000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=400&q=80'],
                ['id' => 8, 'name' => 'Mercedes AMG GT', 'brand' => 'Mercedes-Benz', 'price' => 9500000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=400&q=80'],
                ['id' => 9, 'name' => 'Bentley Continental', 'brand' => 'Bentley', 'price' => 12000000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1563720360172-67b8f3dce741?w=400&q=80'],
                ['id' => 10, 'name' => 'Maserati Ghibli', 'brand' => 'Maserati', 'price' => 6500000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1580274455191-1c62238fa333?w=400&q=80'],
            ];
            
            $displayLatest = !empty($latestCars) ? $latestCars : $defaultLatestCars;
            
            foreach ($displayLatest as $index => $car): 
            ?>
            <a href="product.php?id=<?= $car['id'] ?>" 
               class="car-card group block bg-secondary rounded-2xl overflow-hidden shadow-lg scroll-animate"
               style="animation-delay: <?= $index * 0.1 ?>s">
                <div class="relative overflow-hidden aspect-[4/3]">
                    <img src="<?= $car['image'] ?? 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=400&q=80' ?>" 
                         alt="<?= htmlspecialchars($car['name']) ?>"
                         class="car-image w-full h-full object-cover">
                    <div class="absolute top-3 right-3">
                        <span class="px-2 py-1 bg-green-500 text-white text-xs font-bold rounded-full">
                            Mới
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="text-accent text-sm font-medium"><?= htmlspecialchars($car['brand']) ?></span>
                    <h3 class="text-white font-bold mt-1 group-hover:text-accent transition-colors truncate">
                        <?= htmlspecialchars($car['name']) ?>
                    </h3>
                    <div class="flex items-center justify-between mt-3">
                        <span class="text-lg font-bold gradient-text"><?= number_format($car['price'] / 1000000000, 1) ?> tỷ</span>
                        <span class="text-gray-400 text-sm"><?= $car['year'] ?></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
