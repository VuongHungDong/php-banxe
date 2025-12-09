<?php include __DIR__ . '/header.php'; ?>

<!-- Search Hero Section -->
<section class="relative py-20 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-primary via-secondary to-primary"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-accent rounded-full filter blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-gold rounded-full filter blur-3xl"></div>
    </div>
    
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-2 bg-accent/20 text-accent rounded-full text-sm font-medium mb-4 animate-fadeInUp">
            <i class="fas fa-search mr-2"></i>Tìm kiếm
        </span>
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 animate-fadeInUp delay-100">
            Tìm <span class="gradient-text">Chiếc Xe</span> Của Bạn
        </h1>
        <p class="text-gray-400 text-lg mb-8 animate-fadeInUp delay-200">
            Tìm kiếm trong hàng trăm mẫu xe cao cấp với bộ lọc thông minh
        </p>
        
        <!-- Main Search Form -->
        <form action="search.php" method="GET" class="animate-fadeInUp delay-300">
            <div class="relative max-w-2xl mx-auto">
                <input type="text" 
                       name="keyword" 
                       value="<?= htmlspecialchars($keyword ?? '') ?>"
                       placeholder="Nhập tên xe, thương hiệu hoặc từ khóa..."
                       class="w-full py-5 px-6 pr-16 bg-secondary border border-white/10 rounded-2xl text-white placeholder-gray-400 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 text-lg">
                <button type="submit" 
                        class="absolute right-2 top-1/2 transform -translate-y-1/2 w-12 h-12 bg-gradient-to-r from-accent to-gold rounded-xl flex items-center justify-center text-primary hover:shadow-lg hover:shadow-accent/30 transition-all duration-300">
                    <i class="fas fa-search text-xl"></i>
                </button>
            </div>
        </form>
        
        <!-- Quick Search Tags -->
        <div class="flex flex-wrap justify-center gap-3 mt-6 animate-fadeInUp delay-400">
            <span class="text-gray-400 text-sm">Gợi ý:</span>
            <?php 
            $suggestions = ['Mercedes', 'BMW', 'Porsche', 'SUV', 'Sports Car', 'Electric'];
            foreach ($suggestions as $tag): 
            ?>
            <a href="search.php?keyword=<?= urlencode($tag) ?>" 
               class="px-4 py-2 bg-white/5 border border-white/10 rounded-full text-sm text-gray-300 hover:bg-accent hover:text-primary hover:border-accent transition-all duration-300">
                <?= $tag ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Advanced Filters -->
<section class="py-8 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="search.php" method="GET" id="filterForm">
            <input type="hidden" name="keyword" value="<?= htmlspecialchars($keyword ?? '') ?>">
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                <!-- Category Filter -->
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Danh mục</label>
                    <select name="category_id" 
                            class="w-full bg-secondary border border-white/10 rounded-lg px-4 py-3 text-white focus:border-accent focus:outline-none transition-colors">
                        <option value="">Tất cả</option>
                        <?php 
                        $defaultCategories = [
                            ['id' => 1, 'name' => 'Sedan'],
                            ['id' => 2, 'name' => 'SUV'],
                            ['id' => 3, 'name' => 'Sports Car'],
                            ['id' => 4, 'name' => 'Luxury'],
                            ['id' => 5, 'name' => 'Electric'],
                        ];
                        $displayCategories = !empty($allCategories) ? $allCategories : $defaultCategories;
                        foreach ($displayCategories as $cat): 
                        ?>
                        <option value="<?= $cat['id'] ?>" <?= ($filters['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Brand Filter -->
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Thương hiệu</label>
                    <select name="brand" 
                            class="w-full bg-secondary border border-white/10 rounded-lg px-4 py-3 text-white focus:border-accent focus:outline-none transition-colors">
                        <option value="">Tất cả</option>
                        <?php 
                        $defaultBrands = ['Mercedes-Benz', 'BMW', 'Audi', 'Porsche', 'Lexus', 'Land Rover', 'Ferrari', 'Lamborghini'];
                        $displayBrands = !empty($allBrands) ? $allBrands : $defaultBrands;
                        foreach ($displayBrands as $brand): 
                        ?>
                        <option value="<?= htmlspecialchars($brand) ?>" <?= ($filters['brand'] ?? '') == $brand ? 'selected' : '' ?>>
                            <?= htmlspecialchars($brand) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Min Price -->
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Giá từ (tỷ)</label>
                    <select name="min_price" 
                            class="w-full bg-secondary border border-white/10 rounded-lg px-4 py-3 text-white focus:border-accent focus:outline-none transition-colors">
                        <option value="">Không giới hạn</option>
                        <option value="500000000" <?= ($filters['min_price'] ?? '') == '500000000' ? 'selected' : '' ?>>0.5 tỷ</option>
                        <option value="1000000000" <?= ($filters['min_price'] ?? '') == '1000000000' ? 'selected' : '' ?>>1 tỷ</option>
                        <option value="2000000000" <?= ($filters['min_price'] ?? '') == '2000000000' ? 'selected' : '' ?>>2 tỷ</option>
                        <option value="3000000000" <?= ($filters['min_price'] ?? '') == '3000000000' ? 'selected' : '' ?>>3 tỷ</option>
                        <option value="5000000000" <?= ($filters['min_price'] ?? '') == '5000000000' ? 'selected' : '' ?>>5 tỷ</option>
                        <option value="10000000000" <?= ($filters['min_price'] ?? '') == '10000000000' ? 'selected' : '' ?>>10 tỷ</option>
                    </select>
                </div>
                
                <!-- Max Price -->
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Giá đến (tỷ)</label>
                    <select name="max_price" 
                            class="w-full bg-secondary border border-white/10 rounded-lg px-4 py-3 text-white focus:border-accent focus:outline-none transition-colors">
                        <option value="">Không giới hạn</option>
                        <option value="1000000000" <?= ($filters['max_price'] ?? '') == '1000000000' ? 'selected' : '' ?>>1 tỷ</option>
                        <option value="2000000000" <?= ($filters['max_price'] ?? '') == '2000000000' ? 'selected' : '' ?>>2 tỷ</option>
                        <option value="3000000000" <?= ($filters['max_price'] ?? '') == '3000000000' ? 'selected' : '' ?>>3 tỷ</option>
                        <option value="5000000000" <?= ($filters['max_price'] ?? '') == '5000000000' ? 'selected' : '' ?>>5 tỷ</option>
                        <option value="10000000000" <?= ($filters['max_price'] ?? '') == '10000000000' ? 'selected' : '' ?>>10 tỷ</option>
                        <option value="20000000000" <?= ($filters['max_price'] ?? '') == '20000000000' ? 'selected' : '' ?>>20 tỷ</option>
                    </select>
                </div>
                
                <!-- Year -->
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Năm sản xuất</label>
                    <select name="year" 
                            class="w-full bg-secondary border border-white/10 rounded-lg px-4 py-3 text-white focus:border-accent focus:outline-none transition-colors">
                        <option value="">Tất cả</option>
                        <?php for ($y = 2024; $y >= 2018; $y--): ?>
                        <option value="<?= $y ?>" <?= ($filters['year'] ?? '') == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <!-- Sort -->
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Sắp xếp</label>
                    <select name="sort" 
                            class="w-full bg-secondary border border-white/10 rounded-lg px-4 py-3 text-white focus:border-accent focus:outline-none transition-colors">
                        <option value="created_at" <?= ($filters['sort'] ?? '') == 'created_at' ? 'selected' : '' ?>>Mới nhất</option>
                        <option value="price" data-order="ASC" <?= ($filters['sort'] ?? '') == 'price' && ($filters['order'] ?? '') == 'ASC' ? 'selected' : '' ?>>Giá tăng dần</option>
                        <option value="price" data-order="DESC" <?= ($filters['sort'] ?? '') == 'price' && ($filters['order'] ?? '') == 'DESC' ? 'selected' : '' ?>>Giá giảm dần</option>
                        <option value="name" <?= ($filters['sort'] ?? '') == 'name' ? 'selected' : '' ?>>Tên A-Z</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-center mt-6 space-x-4">
                <button type="submit" 
                        class="px-8 py-3 bg-gradient-to-r from-accent to-gold text-primary font-bold rounded-lg hover:shadow-lg hover:shadow-accent/30 transition-all duration-300">
                    <i class="fas fa-search mr-2"></i>Tìm kiếm
                </button>
                <a href="search.php" 
                   class="px-8 py-3 bg-white/10 text-white font-medium rounded-lg hover:bg-white/20 transition-all duration-300">
                    <i class="fas fa-redo mr-2"></i>Xóa bộ lọc
                </a>
            </div>
        </form>
    </div>
</section>

<!-- Search Results -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (isset($keyword) && !empty($keyword)): ?>
        <!-- Results Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white mb-2">
                    Kết quả cho "<span class="text-accent"><?= htmlspecialchars($keyword) ?></span>"
                </h2>
                <p class="text-gray-400">
                    Tìm thấy <span class="text-white font-medium"><?= $totalResults ?? 12 ?></span> xe phù hợp
                </p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex border border-white/10 rounded-lg overflow-hidden">
                    <button class="px-3 py-2 bg-accent text-primary" id="gridViewBtn">
                        <i class="fas fa-th-large"></i>
                    </button>
                    <button class="px-3 py-2 bg-secondary text-white hover:bg-white/10 transition-colors" id="listViewBtn">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Results Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="resultsGrid">
            <?php 
            $defaultResults = [
                ['id' => 1, 'name' => 'Mercedes-Benz S-Class 2024', 'brand' => 'Mercedes-Benz', 'price' => 5500000000, 'year' => 2024, 'mileage' => '0 km', 'fuel' => 'Xăng', 'image' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=500&q=80'],
                ['id' => 2, 'name' => 'BMW 7 Series 2024', 'brand' => 'BMW', 'price' => 4800000000, 'year' => 2024, 'mileage' => '0 km', 'fuel' => 'Xăng', 'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500&q=80'],
                ['id' => 3, 'name' => 'Porsche 911 Carrera', 'brand' => 'Porsche', 'price' => 8500000000, 'year' => 2024, 'mileage' => '0 km', 'fuel' => 'Xăng', 'image' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500&q=80'],
                ['id' => 4, 'name' => 'Audi RS7 Sportback', 'brand' => 'Audi', 'price' => 6200000000, 'year' => 2024, 'mileage' => '0 km', 'fuel' => 'Xăng', 'image' => 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=500&q=80'],
                ['id' => 5, 'name' => 'Range Rover Sport', 'brand' => 'Land Rover', 'price' => 7800000000, 'year' => 2024, 'mileage' => '0 km', 'fuel' => 'Diesel', 'image' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=500&q=80'],
                ['id' => 6, 'name' => 'Ferrari Roma', 'brand' => 'Ferrari', 'price' => 18000000000, 'year' => 2024, 'mileage' => '0 km', 'fuel' => 'Xăng', 'image' => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=500&q=80'],
                ['id' => 7, 'name' => 'Lamborghini Huracán', 'brand' => 'Lamborghini', 'price' => 15000000000, 'year' => 2024, 'mileage' => '0 km', 'fuel' => 'Xăng', 'image' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=500&q=80'],
                ['id' => 8, 'name' => 'Bentley Continental GT', 'brand' => 'Bentley', 'price' => 12000000000, 'year' => 2024, 'mileage' => '0 km', 'fuel' => 'Xăng', 'image' => 'https://images.unsplash.com/photo-1563720360172-67b8f3dce741?w=500&q=80'],
            ];
            
            $displayResults = !empty($searchResults) ? $searchResults : $defaultResults;
            
            foreach ($displayResults as $index => $product): 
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
                    
                    <!-- Quick specs -->
                    <div class="flex items-center space-x-4 text-sm text-gray-400 mb-4">
                        <span><i class="fas fa-tachometer-alt mr-1"></i><?= $product['mileage'] ?? '0 km' ?></span>
                        <span><i class="fas fa-gas-pump mr-1"></i><?= $product['fuel'] ?? 'Xăng' ?></span>
                    </div>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-white/10">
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
                <a href="#" class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center text-gray-400 hover:bg-accent hover:text-primary transition-all duration-300">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </nav>
        </div>
        
        <?php else: ?>
        <!-- No Search Yet -->
        <div class="text-center py-16">
            <div class="w-24 h-24 bg-accent/20 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-search text-accent text-4xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-white mb-4">Bắt đầu tìm kiếm</h3>
            <p class="text-gray-400 mb-8">Nhập từ khóa hoặc sử dụng bộ lọc để tìm chiếc xe phù hợp với bạn</p>
            
            <!-- Popular Categories -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-3xl mx-auto mt-12">
                <?php 
                $popularCategories = [
                    ['name' => 'Sedan', 'icon' => 'fa-car', 'keyword' => 'sedan'],
                    ['name' => 'SUV', 'icon' => 'fa-truck-monster', 'keyword' => 'suv'],
                    ['name' => 'Sports', 'icon' => 'fa-flag-checkered', 'keyword' => 'sports'],
                    ['name' => 'Electric', 'icon' => 'fa-bolt', 'keyword' => 'electric'],
                ];
                foreach ($popularCategories as $cat): 
                ?>
                <a href="search.php?keyword=<?= urlencode($cat['keyword']) ?>" 
                   class="group p-6 bg-secondary rounded-2xl text-center hover:bg-accent transition-all duration-300">
                    <div class="w-14 h-14 bg-accent/20 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-primary/20 transition-colors">
                        <i class="fas <?= $cat['icon'] ?> text-accent text-xl group-hover:text-primary transition-colors"></i>
                    </div>
                    <h4 class="text-white font-medium group-hover:text-primary transition-colors"><?= $cat['name'] ?></h4>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
    // View toggle
    const gridViewBtn = document.getElementById('gridViewBtn');
    const listViewBtn = document.getElementById('listViewBtn');
    const resultsGrid = document.getElementById('resultsGrid');
    
    if (gridViewBtn && listViewBtn && resultsGrid) {
        gridViewBtn.addEventListener('click', () => {
            resultsGrid.classList.remove('grid-cols-1');
            resultsGrid.classList.add('grid-cols-1', 'md:grid-cols-2', 'lg:grid-cols-3', 'xl:grid-cols-4');
            gridViewBtn.classList.add('bg-accent', 'text-primary');
            gridViewBtn.classList.remove('bg-secondary', 'text-white');
            listViewBtn.classList.remove('bg-accent', 'text-primary');
            listViewBtn.classList.add('bg-secondary', 'text-white');
        });
        
        listViewBtn.addEventListener('click', () => {
            resultsGrid.classList.remove('md:grid-cols-2', 'lg:grid-cols-3', 'xl:grid-cols-4');
            resultsGrid.classList.add('grid-cols-1');
            listViewBtn.classList.add('bg-accent', 'text-primary');
            listViewBtn.classList.remove('bg-secondary', 'text-white');
            gridViewBtn.classList.remove('bg-accent', 'text-primary');
            gridViewBtn.classList.add('bg-secondary', 'text-white');
        });
    }
</script>

<?php include __DIR__ . '/footer.php'; ?>
