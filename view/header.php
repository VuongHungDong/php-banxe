<?php
require_once __DIR__ . '/../core/auth_model.php';
initSession();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'LuxuryCars - Showroom Xe Hơi Cao Cấp' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f172a',
                        secondary: '#1e293b',
                        accent: '#f59e0b',
                        gold: '#d4af37',
                    },
                    fontFamily: {
                        sans: ['Montserrat', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes pulse-glow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(245, 158, 11, 0.3);
            }

            50% {
                box-shadow: 0 0 40px rgba(245, 158, 11, 0.6);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-fadeInLeft {
            animation: fadeInLeft 0.8s ease-out forwards;
        }

        .animate-fadeInRight {
            animation: fadeInRight 0.8s ease-out forwards;
        }

        .animate-scaleIn {
            animation: scaleIn 0.6s ease-out forwards;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .animate-pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }

        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }

        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        .delay-400 {
            animation-delay: 0.4s;
        }

        .delay-500 {
            animation-delay: 0.5s;
        }

        /* Scroll animations */
        .scroll-animate {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .scroll-animate.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Card hover effects */
        .car-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .car-card:hover {
            transform: translateY(-10px);
        }

        .car-card:hover .car-image {
            transform: scale(1.1);
        }

        .car-card .car-image {
            transition: transform 0.5s ease;
        }

        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #f59e0b 0%, #d4af37 50%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        ::-webkit-scrollbar-thumb {
            background: #f59e0b;
            border-radius: 4px;
        }

        /* Glass effect */
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Navigation dropdown */
        .nav-link {
            position: relative;
            overflow: hidden;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: #f59e0b;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .nav-link:hover::after {
            transform: translateX(0);
        }
    </style>
</head>

<body class="bg-primary font-sans text-white">
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" id="header">
        <nav class="glass">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <!-- Logo -->
                    <a href="home.php" class="flex items-center space-x-3 group">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-accent to-gold rounded-lg flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300">
                            <i class="fas fa-car text-primary text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold gradient-text">LuxuryCars</span>
                    </a>

                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="home.php"
                            class="nav-link text-white hover:text-accent transition-colors py-2 font-medium">
                            <i class="fas fa-home mr-2"></i>Trang chủ
                        </a>
                        <a href="category.php"
                            class="nav-link text-white hover:text-accent transition-colors py-2 font-medium">
                            <i class="fas fa-th-large mr-2"></i>Danh mục
                        </a>
                        <a href="search.php"
                            class="nav-link text-white hover:text-accent transition-colors py-2 font-medium">
                            <i class="fas fa-search mr-2"></i>Tìm kiếm
                        </a>

                        <!-- Cart Icon -->
                        <a href="cart.php" class="relative group">
                            <div
                                class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white group-hover:bg-accent group-hover:text-primary transition-all duration-300">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                                <span
                                    class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center border-2 border-primary">
                                    <?= array_sum(array_column($_SESSION['cart'], 'quantity')) ?>
                                </span>
                            <?php endif; ?>
                        </a>

                        <i class="fas fa-phone mr-2"></i>Hotline
                        </a>

                        <!-- User Menu -->
                        <?php if (isLoggedIn()): ?>
                            <div class="relative group">
                                <button
                                    class="flex items-center space-x-2 text-white hover:text-accent transition-colors focus:outline-none">
                                    <div
                                        class="w-8 h-8 rounded-full bg-accent/20 flex items-center justify-center text-accent">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <span
                                        class="font-medium hidden lg:block"><?= htmlspecialchars($_SESSION['user_email']) ?></span>
                                    <i
                                        class="fas fa-chevron-down text-xs opacity-70 group-hover:rotate-180 transition-transform duration-300"></i>
                                </button>

                                <!-- Dropdown -->
                                <div
                                    class="absolute right-0 mt-2 w-48 bg-secondary rounded-xl shadow-xl border border-white/10 overflow-hidden transform opacity-0 scale-95 group-hover:opacity-100 group-hover:scale-100 transition-all duration-300 origin-top-right invisible group-hover:visible z-50">
                                    <div class="py-2">
                                        <?php if (isAdmin()): ?>
                                            <a href="admin/index.php"
                                                class="block px-4 py-2 text-white hover:bg-white/10 hover:text-accent transition-colors">
                                                <i class="fas fa-tachometer-alt w-6"></i>Quản trị
                                            </a>
                                        <?php endif; ?>
                                        <a href="#"
                                            class="block px-4 py-2 text-white hover:bg-white/10 hover:text-accent transition-colors">
                                            <i class="fas fa-history w-6"></i>Đơn hàng
                                        </a>
                                        <a href="#"
                                            class="block px-4 py-2 text-white hover:bg-white/10 hover:text-accent transition-colors">
                                            <i class="fas fa-cog w-6"></i>Cài đặt
                                        </a>
                                        <div class="border-t border-white/10 my-1"></div>
                                        <a href="logout.php"
                                            class="block px-4 py-2 text-red-400 hover:bg-red-500/10 transition-colors">
                                            <i class="fas fa-sign-out-alt w-6"></i>Đăng xuất
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <a href="login.php"
                                class="flex items-center space-x-2 text-white hover:text-accent transition-colors font-medium">
                                <i class="fas fa-user-circle text-xl"></i>
                                <span>Đăng nhập</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button class="md:hidden text-white text-2xl" id="menuBtn">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </nav>

        <!-- Mobile Menu -->
        <div class="md:hidden hidden glass" id="mobileMenu">
            <div class="px-4 py-4 space-y-3">
                <a href="home.php" class="block text-white hover:text-accent transition-colors py-2">
                    <i class="fas fa-home mr-2"></i>Trang chủ
                </a>
                <a href="category.php" class="block text-white hover:text-accent transition-colors py-2">
                    <i class="fas fa-th-large mr-2"></i>Danh mục
                </a>
                <a href="search.php" class="block text-white hover:text-accent transition-colors py-2">
                    <i class="fas fa-search mr-2"></i>Tìm kiếm
                </a>
                <a href="cart.php" class="block text-white hover:text-accent transition-colors py-2">
                    <i class="fas fa-shopping-cart mr-2"></i>Giỏ hàng
                    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span class="inline-block px-2 py-0.5 bg-red-500 text-white text-xs rounded-full ml-2">
                            <?= array_sum(array_column($_SESSION['cart'], 'quantity')) ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </header>

    <!-- Spacer for fixed header -->
    <div class="h-20"></div>

    <script>
        // Header scroll effect
        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('bg-primary/95', 'shadow-lg');
            } else {
                header.classList.remove('bg-primary/95', 'shadow-lg');
            }
        });
    </script>