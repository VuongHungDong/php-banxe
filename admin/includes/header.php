<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin Panel' ?> | LuxuryCars</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1a1c23',
                        sidebar: '#121317',
                        card: '#24262d',
                        accent: '#6366f1',
                        success: '#22c55e',
                        warning: '#f59e0b',
                        danger: '#ef4444',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Jazzmin-inspired Admin Styles */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #1a1c23;
        }
        ::-webkit-scrollbar-thumb {
            background: #6366f1;
            border-radius: 3px;
        }
        
        .sidebar-link {
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(99, 102, 241, 0.1);
            border-left-color: #6366f1;
        }
        .sidebar-link.active {
            color: #6366f1;
        }
        
        .stat-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 40px rgba(99, 102, 241, 0.1);
        }
        
        .table-row {
            transition: background 0.2s ease;
        }
        .table-row:hover {
            background: rgba(255, 255, 255, 0.02);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);
            transform: translateY(-2px);
        }
        
        /* Mobile sidebar */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.open {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-primary font-sans text-white min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="sidebar fixed lg:static inset-y-0 left-0 w-64 bg-sidebar z-50 flex flex-col">
            <!-- Logo -->
            <div class="h-16 flex items-center px-6 border-b border-white/5">
                <a href="index.php" class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-accent to-purple-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-car text-white"></i>
                    </div>
                    <div>
                        <span class="font-bold text-lg text-white">LuxuryCars</span>
                        <span class="block text-xs text-gray-500">Admin Panel</span>
                    </div>
                </a>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto py-4">
                <div class="px-4 mb-2">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Main</span>
                </div>
                
                <a href="index.php" class="sidebar-link flex items-center px-6 py-3 text-gray-400 hover:text-white <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie w-5 mr-3"></i>
                    <span>Dashboard</span>
                </a>
                
                <div class="px-4 mt-6 mb-2">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Quản lý</span>
                </div>
                
                <a href="products.php" class="sidebar-link flex items-center px-6 py-3 text-gray-400 hover:text-white <?= basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : '' ?>">
                    <i class="fas fa-car-side w-5 mr-3"></i>
                    <span>Sản phẩm</span>
                </a>
                
                <a href="categories.php" class="sidebar-link flex items-center px-6 py-3 text-gray-400 hover:text-white <?= basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : '' ?>">
                    <i class="fas fa-folder w-5 mr-3"></i>
                    <span>Danh mục</span>
                </a>
                
                <a href="orders.php" class="sidebar-link flex items-center px-6 py-3 text-gray-400 hover:text-white <?= basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart w-5 mr-3"></i>
                    <span>Đơn hàng</span>
                    <?php if (isset($pendingOrders) && $pendingOrders > 0): ?>
                    <span class="ml-auto bg-danger text-white text-xs px-2 py-0.5 rounded-full"><?= $pendingOrders ?></span>
                    <?php endif; ?>
                </a>
                
                <a href="users.php" class="sidebar-link flex items-center px-6 py-3 text-gray-400 hover:text-white <?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">
                    <i class="fas fa-users w-5 mr-3"></i>
                    <span>Người dùng</span>
                </a>
                
                <div class="px-4 mt-6 mb-2">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Hệ thống</span>
                </div>
                
                <a href="settings.php" class="sidebar-link flex items-center px-6 py-3 text-gray-400 hover:text-white <?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>">
                    <i class="fas fa-cog w-5 mr-3"></i>
                    <span>Cài đặt</span>
                </a>
                
                <a href="../home.php" target="_blank" class="sidebar-link flex items-center px-6 py-3 text-gray-400 hover:text-white">
                    <i class="fas fa-external-link-alt w-5 mr-3"></i>
                    <span>Xem website</span>
                </a>
            </nav>
            
            <!-- User -->
            <div class="p-4 border-t border-white/5">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-accent to-purple-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                    <a href="../logout.php" class="text-gray-400 hover:text-danger transition-colors" title="Đăng xuất">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <div class="flex-1 lg:ml-0">
            <!-- Top Header -->
            <header class="h-16 bg-card/50 backdrop-blur-sm border-b border-white/5 flex items-center justify-between px-6 sticky top-0 z-40">
                <!-- Mobile menu button -->
                <button class="lg:hidden text-gray-400 hover:text-white" id="sidebarToggle">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <!-- Search -->
                <div class="hidden md:flex items-center flex-1 max-w-md ml-6">
                    <div class="relative w-full">
                        <input type="text" placeholder="Tìm kiếm..." 
                               class="w-full bg-primary border border-white/10 rounded-lg pl-10 pr-4 py-2 text-sm text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                    </div>
                </div>
                
                <!-- Right -->
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <button class="relative text-gray-400 hover:text-white transition-colors">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-danger text-white text-xs rounded-full flex items-center justify-center">3</span>
                    </button>
                    
                    <!-- Quick actions -->
                    <button class="text-gray-400 hover:text-white transition-colors">
                        <i class="fas fa-th text-xl"></i>
                    </button>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="p-6">
