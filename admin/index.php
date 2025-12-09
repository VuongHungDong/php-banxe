<?php
session_start();
require_once '../db/pdo.php';
require_once '../core/admin_model.php';
require_once '../core/auth_model.php';

// Kiểm tra quyền admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Dashboard';

// Lấy dữ liệu thống kê
$stats = getDashboardStats($pdo);
$recentOrders = getRecentOrders($pdo, 5);
$topProducts = getTopProducts($pdo, 5);
$monthlyRevenue = getMonthlyRevenue($pdo);

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-white">Dashboard</h1>
    <p class="text-gray-400">Xin chào, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?>! Đây là tổng quan về cửa hàng của bạn.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Revenue -->
    <div class="stat-card bg-card rounded-xl p-6 border border-white/5">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-success/20 to-success/5 rounded-xl flex items-center justify-center">
                <i class="fas fa-dollar-sign text-success text-xl"></i>
            </div>
            <span class="text-success text-sm font-medium">
                <i class="fas fa-arrow-up mr-1"></i>12%
            </span>
        </div>
        <h3 class="text-2xl font-bold text-white"><?= number_format($stats['total_revenue'] ?? 0, 0, ',', '.') ?>đ</h3>
        <p class="text-gray-400 text-sm">Tổng doanh thu</p>
    </div>
    
    <!-- Orders -->
    <div class="stat-card bg-card rounded-xl p-6 border border-white/5">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-accent/20 to-accent/5 rounded-xl flex items-center justify-center">
                <i class="fas fa-shopping-cart text-accent text-xl"></i>
            </div>
            <span class="text-accent text-sm font-medium">
                <i class="fas fa-arrow-up mr-1"></i>8%
            </span>
        </div>
        <h3 class="text-2xl font-bold text-white"><?= number_format($stats['total_orders'] ?? 0) ?></h3>
        <p class="text-gray-400 text-sm">Tổng đơn hàng</p>
    </div>
    
    <!-- Products -->
    <div class="stat-card bg-card rounded-xl p-6 border border-white/5">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-warning/20 to-warning/5 rounded-xl flex items-center justify-center">
                <i class="fas fa-car text-warning text-xl"></i>
            </div>
            <span class="text-warning text-sm font-medium">
                <i class="fas fa-plus mr-1"></i>5
            </span>
        </div>
        <h3 class="text-2xl font-bold text-white"><?= number_format($stats['total_products'] ?? 0) ?></h3>
        <p class="text-gray-400 text-sm">Sản phẩm</p>
    </div>
    
    <!-- Users -->
    <div class="stat-card bg-card rounded-xl p-6 border border-white/5">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-purple-500/20 to-purple-500/5 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-purple-500 text-xl"></i>
            </div>
            <span class="text-purple-400 text-sm font-medium">
                <i class="fas fa-arrow-up mr-1"></i>24%
            </span>
        </div>
        <h3 class="text-2xl font-bold text-white"><?= number_format($stats['total_users'] ?? 0) ?></h3>
        <p class="text-gray-400 text-sm">Người dùng</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Revenue Chart -->
    <div class="lg:col-span-2 bg-card rounded-xl p-6 border border-white/5">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-white">Doanh thu theo tháng</h2>
            <select class="bg-primary border border-white/10 rounded-lg px-3 py-1.5 text-sm text-gray-400 focus:outline-none focus:border-accent">
                <option>2024</option>
                <option>2023</option>
            </select>
        </div>
        <canvas id="revenueChart" height="300"></canvas>
    </div>
    
    <!-- Top Products -->
    <div class="bg-card rounded-xl p-6 border border-white/5">
        <h2 class="text-lg font-semibold text-white mb-6">Xe bán chạy</h2>
        <div class="space-y-4">
            <?php if (empty($topProducts)): ?>
            <p class="text-gray-500 text-center py-4">Chưa có dữ liệu</p>
            <?php else: ?>
            <?php foreach ($topProducts as $index => $product): ?>
            <div class="flex items-center space-x-3">
                <span class="w-6 h-6 bg-accent/20 text-accent rounded-full flex items-center justify-center text-xs font-bold">
                    <?= $index + 1 ?>
                </span>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-white truncate"><?= htmlspecialchars($product['name']) ?></p>
                    <p class="text-xs text-gray-500"><?= $product['total_sold'] ?> đã bán</p>
                </div>
                <span class="text-sm text-success font-medium"><?= number_format($product['revenue'] ?? 0, 0, ',', '.') ?>đ</span>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-card rounded-xl border border-white/5 overflow-hidden">
    <div class="p-6 border-b border-white/5 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-white">Đơn hàng gần đây</h2>
        <a href="orders.php" class="text-accent hover:text-accent/80 text-sm font-medium">
            Xem tất cả <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left text-gray-400 text-sm border-b border-white/5">
                    <th class="px-6 py-4 font-medium">Mã đơn</th>
                    <th class="px-6 py-4 font-medium">Khách hàng</th>
                    <th class="px-6 py-4 font-medium">Tổng tiền</th>
                    <th class="px-6 py-4 font-medium">Trạng thái</th>
                    <th class="px-6 py-4 font-medium">Ngày đặt</th>
                    <th class="px-6 py-4 font-medium">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-3 block"></i>
                        Chưa có đơn hàng nào
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($recentOrders as $order): ?>
                <tr class="table-row border-b border-white/5">
                    <td class="px-6 py-4">
                        <span class="text-white font-medium">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></span>
                    </td>
                    <td class="px-6 py-4">
                        <div>
                            <p class="text-white"><?= htmlspecialchars($order['customer_name']) ?></p>
                            <p class="text-gray-500 text-sm"><?= htmlspecialchars($order['customer_email'] ?? '') ?></p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-white font-medium">
                        <?= number_format($order['total_amount'], 0, ',', '.') ?>đ
                    </td>
                    <td class="px-6 py-4">
                        <?php
                        $statusClasses = [
                            'pending' => 'bg-warning/20 text-warning',
                            'processing' => 'bg-accent/20 text-accent',
                            'shipping' => 'bg-blue-500/20 text-blue-400',
                            'completed' => 'bg-success/20 text-success',
                            'cancelled' => 'bg-danger/20 text-danger',
                        ];
                        $statusLabels = [
                            'pending' => 'Chờ xử lý',
                            'processing' => 'Đang xử lý',
                            'shipping' => 'Đang giao',
                            'completed' => 'Hoàn thành',
                            'cancelled' => 'Đã hủy',
                        ];
                        $status = $order['status'] ?? 'pending';
                        ?>
                        <span class="px-3 py-1 rounded-full text-xs font-medium <?= $statusClasses[$status] ?? $statusClasses['pending'] ?>">
                            <?= $statusLabels[$status] ?? 'Chờ xử lý' ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-400">
                        <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <a href="order-detail.php?id=<?= $order['id'] ?>" 
                               class="w-8 h-8 bg-accent/10 text-accent rounded-lg flex items-center justify-center hover:bg-accent/20 transition-colors">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Revenue Chart
const ctx = document.getElementById('revenueChart').getContext('2d');
const monthlyData = <?= json_encode($monthlyRevenue) ?>;

const labels = monthlyData.map(item => 'Tháng ' + item.month);
const data = monthlyData.map(item => item.revenue);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels.length > 0 ? labels : ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
        datasets: [{
            label: 'Doanh thu',
            data: data.length > 0 ? data : [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#6366f1',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: '#24262d',
                titleColor: '#fff',
                bodyColor: '#9ca3af',
                borderColor: 'rgba(255,255,255,0.1)',
                borderWidth: 1,
                padding: 12,
                callbacks: {
                    label: function(context) {
                        return new Intl.NumberFormat('vi-VN').format(context.raw) + 'đ';
                    }
                }
            }
        },
        scales: {
            x: {
                grid: {
                    color: 'rgba(255,255,255,0.05)',
                },
                ticks: {
                    color: '#9ca3af'
                }
            },
            y: {
                grid: {
                    color: 'rgba(255,255,255,0.05)',
                },
                ticks: {
                    color: '#9ca3af',
                    callback: function(value) {
                        return new Intl.NumberFormat('vi-VN', { 
                            notation: 'compact',
                            compactDisplay: 'short'
                        }).format(value);
                    }
                }
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>
