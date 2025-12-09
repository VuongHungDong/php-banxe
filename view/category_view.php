<?php include __DIR__ . '/header.php'; ?>

<!-- Page Header -->
<section class="relative py-20 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-primary via-secondary to-primary"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-accent rounded-full filter blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-gold rounded-full filter blur-3xl"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-2 bg-accent/20 text-accent rounded-full text-sm font-medium mb-4 animate-fadeInUp">
            <i class="fas fa-th-large mr-2"></i>Danh mục xe
        </span>
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 animate-fadeInUp delay-100">
            <?php if (isset($category)): ?>
                <?= htmlspecialchars($category['name']) ?>
            <?php else: ?>
                Tất Cả <span class="gradient-text">Danh Mục</span>
            <?php endif; ?>
        </h1>
        <p class="text-gray-400 text-lg max-w-2xl mx-auto animate-fadeInUp delay-200">
            Khám phá bộ sưu tập xe hơi cao cấp đa dạng của chúng tôi
        </p>
        
        <!-- Breadcrumb -->
        <nav class="flex justify-center mt-8 animate-fadeInUp delay-300">
            <ol class="inline-flex items-center space-x-2 text-sm">
                <li>
                    <a href="home.php" class="text-gray-400 hover:text-accent transition-colors">
                        <i class="fas fa-home"></i>
                    </a>
                </li>
                <li><span class="text-gray-600">/</span></li>
                <li>
                    <a href="category.php" class="text-gray-400 hover:text-accent transition-colors">Danh mục</a>
                </li>
                <?php if (isset($category)): ?>
                <li><span class="text-gray-600">/</span></li>
                <li><span class="text-accent"><?= htmlspecialchars($category['name']) ?></span></li>
                <?php endif; ?>
            </ol>
        </nav>
    </div>
</section>

<?php if (!isset($category) || !$category): ?>
<!-- All Categories Grid -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php 
            $defaultCategories = [
                ['id' => 1, 'name' => 'Sedan', 'description' => 'Xe sedan sang trọng, tiện nghi', 'product_count' => 24, 'icon' => 'fa-car', 'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500&q=80'],
                ['id' => 2, 'name' => 'SUV & Crossover', 'description' => 'Xe gầm cao, đa dụng', 'product_count' => 32, 'icon' => 'fa-truck-monster', 'image' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=500&q=80'],
                ['id' => 3, 'name' => 'Sports Car', 'description' => 'Xe thể thao, tốc độ cao', 'product_count' => 18, 'icon' => 'fa-flag-checkered', 'image' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500&q=80'],
                ['id' => 4, 'name' => 'Luxury', 'description' => 'Xe siêu sang, đẳng cấp', 'product_count' => 15, 'icon' => 'fa-crown', 'image' => 'https://images.unsplash.com/photo-1563720360172-67b8f3dce741?w=500&q=80'],
                ['id' => 5, 'name' => 'Electric', 'description' => 'Xe điện thân thiện môi trường', 'product_count' => 12, 'icon' => 'fa-bolt', 'image' => 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=500&q=80'],
                ['id' => 6, 'name' => 'Convertible', 'description' => 'Xe mui trần thoáng đãng', 'product_count' => 8, 'icon' => 'fa-wind', 'image' => 'https://images.unsplash.com/photo-1507136566006-cfc505b114fc?w=500&q=80'],
                ['id' => 7, 'name' => 'Coupe', 'description' => 'Xe 2 cửa thể thao', 'product_count' => 14, 'icon' => 'fa-car-side', 'image' => 'https://images.unsplash.com/photo-1542362567-b07e54358753?w=500&q=80'],
                ['id' => 8, 'name' => 'Pickup & Truck', 'description' => 'Xe bán tải mạnh mẽ', 'product_count' => 10, 'icon' => 'fa-truck-pickup', 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=500&q=80'],
            ];
            
            $displayCategories = !empty($categories) ? $categories : $defaultCategories;
            
            foreach ($displayCategories as $index => $cat): 
            ?>
            <a href="category.php?id=<?= $cat['id'] ?>" 
               class="group relative bg-secondary rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl hover:shadow-accent/10 transition-all duration-500 scroll-animate"
               style="animation-delay: <?= $index * 0.1 ?>s">
                <!-- Image -->
                <div class="relative h-56 overflow-hidden">
                    <img src="<?= $cat['image'] ?? 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500&q=80' ?>" 
                         alt="<?= htmlspecialchars($cat['name']) ?>"
                         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-secondary via-secondary/50 to-transparent"></div>
                    
                    <!-- Icon -->
                    <div class="absolute top-4 left-4">
                        <div class="w-14 h-14 bg-gradient-to-br from-accent to-gold rounded-2xl flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300">
                            <i class="fas <?= $cat['icon'] ?? 'fa-car' ?> text-primary text-xl"></i>
                        </div>
                    </div>
                    
                    <!-- Count Badge -->
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1 bg-white/20 backdrop-blur-sm text-white text-sm font-medium rounded-full">
                            <?= $cat['product_count'] ?? 0 ?> xe
                        </span>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-accent transition-colors">
                        <?= htmlspecialchars($cat['name']) ?>
                    </h3>
                    <p class="text-gray-400 text-sm mb-4">
                        <?= htmlspecialchars($cat['description'] ?? 'Khám phá các mẫu xe trong danh mục này') ?>
                    </p>
                    <div class="flex items-center text-accent font-medium">
                        <span>Xem tất cả</span>
                        <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-2 transition-transform"></i>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php else: ?>
<!-- Category Products -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <aside class="lg:w-72 flex-shrink-0">
                <div class="glass rounded-2xl p-6 sticky top-28">
                    <h3 class="text-white font-bold text-lg mb-6 flex items-center">
                        <i class="fas fa-filter mr-2 text-accent"></i>Bộ lọc
                    </h3>
                    
                    <!-- Price Range -->
                    <div class="mb-6">
                        <h4 class="text-white font-medium mb-3">Khoảng giá</h4>
                        <div class="space-y-2">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 accent-accent">
                                <span class="text-gray-400 group-hover:text-white transition-colors">Dưới 1 tỷ</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 accent-accent">
                                <span class="text-gray-400 group-hover:text-white transition-colors">1 - 3 tỷ</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 accent-accent">
                                <span class="text-gray-400 group-hover:text-white transition-colors">3 - 5 tỷ</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 accent-accent">
                                <span class="text-gray-400 group-hover:text-white transition-colors">5 - 10 tỷ</span>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <input type="checkbox" class="w-4 h-4 accent-accent">
                                <span class="text-gray-400 group-hover:text-white transition-colors">Trên 10 tỷ</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Brands -->
                    <div class="mb-6">
                        <h4 class="text-white font-medium mb-3">Thương hiệu</h4>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            <?php 
                            $defaultBrands = ['Mercedes-Benz', 'BMW', 'Audi', 'Porsche', 'Lexus', 'Land Rover', 'Bentley', 'Ferrari'];
                            $displayBrands = !empty($brands) ? $brands : $defaultBrands;
                            foreach ($displayBrands as $brand): 
                            ?>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <input type="checkbox" name="brand[]" value="<?= htmlspecialchars($brand) ?>" class="w-4 h-4 accent-accent">
                                <span class="text-gray-400 group-hover:text-white transition-colors"><?= htmlspecialchars($brand) ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Year -->
                    <div class="mb-6">
                        <h4 class="text-white font-medium mb-3">Năm sản xuất</h4>
                        <select class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2 text-white focus:border-accent focus:outline-none">
                            <option value="">Tất cả năm</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                            <option value="2021">2021</option>
                        </select>
                    </div>
                    
                    <!-- Apply Button -->
                    <button class="w-full py-3 bg-gradient-to-r from-accent to-gold text-primary font-bold rounded-lg hover:shadow-lg hover:shadow-accent/30 transition-all duration-300">
                        Áp dụng bộ lọc
                    </button>
                </div>
            </aside>
            
            <!-- Products Grid -->
            <div class="flex-1">
                <!-- Toolbar -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                    <div class="text-gray-400">
                        Hiển thị <span class="text-white font-medium"><?= count($products ?? []) ?: 12 ?></span> xe
                    </div>
                    <div class="flex items-center space-x-4">
                        <select class="bg-secondary border border-white/10 rounded-lg px-4 py-2 text-white focus:border-accent focus:outline-none">
                            <option value="newest">Mới nhất</option>
                            <option value="price_asc">Giá tăng dần</option>
                            <option value="price_desc">Giá giảm dần</option>
                            <option value="name">Tên A-Z</option>
                        </select>
                        <div class="flex border border-white/10 rounded-lg overflow-hidden">
                            <button class="px-3 py-2 bg-accent text-primary">
                                <i class="fas fa-th-large"></i>
                            </button>
                            <button class="px-3 py-2 bg-secondary text-white hover:bg-white/10 transition-colors">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Products -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <?php 
                    $defaultProducts = [
                        ['id' => 1, 'name' => 'Mercedes-Benz S-Class 2024', 'brand' => 'Mercedes-Benz', 'price' => 5500000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=500&q=80'],
                        ['id' => 2, 'name' => 'BMW 7 Series 2024', 'brand' => 'BMW', 'price' => 4800000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500&q=80'],
                        ['id' => 3, 'name' => 'Audi A8 L 2024', 'brand' => 'Audi', 'price' => 4500000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=500&q=80'],
                        ['id' => 4, 'name' => 'Lexus LS 500h 2024', 'brand' => 'Lexus', 'price' => 5200000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1580274455191-1c62238fa333?w=500&q=80'],
                        ['id' => 5, 'name' => 'Porsche Panamera 2024', 'brand' => 'Porsche', 'price' => 6800000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500&q=80'],
                        ['id' => 6, 'name' => 'Maserati Quattroporte 2024', 'brand' => 'Maserati', 'price' => 7200000000, 'year' => 2024, 'image' => 'https://images.unsplash.com/photo-1563720360172-67b8f3dce741?w=500&q=80'],
                    ];
                    
                    $displayProducts = !empty($products) ? $products : $defaultProducts;
                    
                    foreach ($displayProducts as $index => $product): 
                    ?>
                    <div class="car-card group bg-secondary rounded-2xl overflow-hidden shadow-lg scroll-animate"
                         style="animation-delay: <?= $index * 0.05 ?>s">
                        <!-- Image -->
                        <div class="relative overflow-hidden aspect-[4/3]">
                            <img src="<?= $product['image'] ?? 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500&q=80' ?>" 
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 class="car-image w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-secondary via-transparent to-transparent opacity-60"></div>
                            
                            <!-- Quick actions -->
                            <div class="absolute top-4 right-4 flex flex-col space-y-2 opacity-0 group-hover:opacity-100 transform translate-x-4 group-hover:translate-x-0 transition-all duration-300">
                                <button class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-accent hover:text-primary transition-all duration-300">
                                    <i class="fas fa-heart"></i>
                                </button>
                                <button class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-accent hover:text-primary transition-all duration-300">
                                    <i class="fas fa-exchange-alt"></i>
                                </button>
                            </div>
                            
                            <!-- View button -->
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                                <a href="product.php?id=<?= $product['id'] ?>" 
                                   class="px-6 py-3 bg-white/90 text-primary font-bold rounded-full transform scale-90 group-hover:scale-100 transition-all duration-300 hover:bg-accent">
                                    <i class="fas fa-eye mr-2"></i>Chi tiết
                                </a>
                            </div>
                        </div>
                        
                        <!-- Content -->
                        <div class="p-5">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-accent text-sm font-medium"><?= htmlspecialchars($product['brand']) ?></span>
                                <span class="text-gray-400 text-sm"><i class="fas fa-calendar mr-1"></i><?= $product['year'] ?></span>
                            </div>
                            <h3 class="text-white font-bold text-lg mb-3 group-hover:text-accent transition-colors line-clamp-2">
                                <?= htmlspecialchars($product['name']) ?>
                            </h3>
                            <div class="flex items-center justify-between">
                                <div class="text-xl font-bold gradient-text">
                                    <?= number_format($product['price'] / 1000000000, 1) ?> tỷ
                                </div>
                                <a href="product.php?id=<?= $product['id'] ?>" 
                                   class="w-10 h-10 bg-accent/20 rounded-full flex items-center justify-center text-accent hover:bg-accent hover:text-primary transition-all duration-300">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <div class="flex justify-center mt-12">
                    <nav class="flex items-center space-x-2">
                        <a href="#" class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center text-gray-400 hover:bg-accent hover:text-primary transition-all duration-300">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-accent rounded-lg flex items-center justify-center text-primary font-bold">1</a>
                        <a href="#" class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center text-gray-400 hover:bg-accent hover:text-primary transition-all duration-300">2</a>
                        <a href="#" class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center text-gray-400 hover:bg-accent hover:text-primary transition-all duration-300">3</a>
                        <span class="text-gray-400 px-2">...</span>
                        <a href="#" class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center text-gray-400 hover:bg-accent hover:text-primary transition-all duration-300">10</a>
                        <a href="#" class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center text-gray-400 hover:bg-accent hover:text-primary transition-all duration-300">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
