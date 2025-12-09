<?php
session_start();
require_once '../db/pdo.php';
require_once '../core/checkout_model.php';
require_once '../core/auth_model.php';

// Kiểm tra quyền admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$orderId) {
    header('Location: orders.php');
    exit;
}

$order = getOrderById($pdo, $orderId);
if (!$order) {
    header('Location: orders.php');
    exit;
}

$orderItems = getOrderItems($pdo, $orderId);
$pageTitle = 'Đơn hàng #' . str_pad($orderId, 5, '0', STR_PAD_LEFT);

// Xử lý cập nhật trạng thái
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_status') {
        $status = $_POST['status'] ?? '';
        if (updateOrderStatus($pdo, $orderId, $status)) {
            $order['status'] = $status;
        }
    }
}

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 space-y-4 md:space-y-0">
    <div>
        <div class="flex items-center space-x-3 mb-2">
            <a href="orders.php" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold text-white"><?= $pageTitle ?></h1>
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
            $orderStatus = $order['status'] ?? 'pending';
            ?>
            <span class="px-3 py-1 rounded-full text-xs font-medium <?= $statusClasses[$orderStatus] ?>">
                <?= $statusLabels[$orderStatus] ?>
            </span>
        </div>
        <p class="text-gray-400">Đặt hàng lúc <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
    </div>
    
    <div class="flex items-center space-x-3">
        <button onclick="window.print()" class="px-4 py-2 border border-white/10 rounded-lg text-gray-400 hover:text-white hover:border-white/20 transition-colors">
            <i class="fas fa-print mr-2"></i>In đơn
        </button>
        <button onclick="openStatusModal()" class="btn-primary px-4 py-2 rounded-lg font-medium">
            <i class="fas fa-edit mr-2"></i>Cập nhật
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Items -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-card rounded-xl border border-white/5 overflow-hidden">
            <div class="p-6 border-b border-white/5">
                <h2 class="text-lg font-semibold text-white">Sản phẩm đặt mua</h2>
            </div>
            <div class="divide-y divide-white/5">
                <?php foreach ($orderItems as $item): ?>
                <div class="p-6 flex items-center space-x-4">
                    <div class="w-20 h-20 bg-primary rounded-lg overflow-hidden flex-shrink-0">
                        <?php if ($item['image']): ?>
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="" class="w-full h-full object-cover">
                        <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-gray-600">
                            <i class="fas fa-car text-2xl"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-white font-medium mb-1"><?= htmlspecialchars($item['product_name']) ?></h3>
                        <p class="text-gray-500 text-sm">Số lượng: <?= $item['quantity'] ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-white font-medium"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</p>
                        <p class="text-gray-500 text-sm"><?= number_format($item['price'], 0, ',', '.') ?>đ / chiếc</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="p-6 bg-primary/50 border-t border-white/5">
                <div class="flex justify-between items-center">
                    <span class="text-gray-400">Tổng cộng</span>
                    <span class="text-2xl font-bold text-white"><?= number_format($order['total_amount'], 0, ',', '.') ?>đ</span>
                </div>
            </div>
        </div>
        
        <!-- Order Timeline -->
        <div class="bg-card rounded-xl border border-white/5 p-6">
            <h2 class="text-lg font-semibold text-white mb-6">Lịch sử đơn hàng</h2>
            <div class="relative pl-8 space-y-6">
                <div class="absolute left-3 top-2 bottom-2 w-0.5 bg-white/10"></div>
                
                <div class="relative">
                    <div class="absolute -left-5 w-4 h-4 bg-success rounded-full"></div>
                    <p class="text-white font-medium">Đơn hàng được tạo</p>
                    <p class="text-gray-500 text-sm"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                </div>
                
                <?php if ($order['status'] !== 'pending'): ?>
                <div class="relative">
                    <div class="absolute -left-5 w-4 h-4 bg-accent rounded-full"></div>
                    <p class="text-white font-medium">Đang xử lý</p>
                    <p class="text-gray-500 text-sm">Đơn hàng đang được xác nhận</p>
                </div>
                <?php endif; ?>
                
                <?php if (in_array($order['status'], ['shipping', 'completed'])): ?>
                <div class="relative">
                    <div class="absolute -left-5 w-4 h-4 bg-blue-500 rounded-full"></div>
                    <p class="text-white font-medium">Đang giao hàng</p>
                    <p class="text-gray-500 text-sm">Đơn hàng đang trên đường giao</p>
                </div>
                <?php endif; ?>
                
                <?php if ($order['status'] === 'completed'): ?>
                <div class="relative">
                    <div class="absolute -left-5 w-4 h-4 bg-success rounded-full"></div>
                    <p class="text-white font-medium">Hoàn thành</p>
                    <p class="text-gray-500 text-sm">Đơn hàng đã giao thành công</p>
                </div>
                <?php endif; ?>
                
                <?php if ($order['status'] === 'cancelled'): ?>
                <div class="relative">
                    <div class="absolute -left-5 w-4 h-4 bg-danger rounded-full"></div>
                    <p class="text-white font-medium">Đã hủy</p>
                    <p class="text-gray-500 text-sm">Đơn hàng đã bị hủy</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Customer Info -->
        <div class="bg-card rounded-xl border border-white/5 p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Thông tin khách hàng</h2>
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-accent to-purple-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div>
                        <p class="text-white font-medium"><?= htmlspecialchars($order['customer_name']) ?></p>
                        <p class="text-gray-500 text-sm">Khách hàng</p>
                    </div>
                </div>
                
                <div class="pt-4 border-t border-white/5 space-y-3">
                    <div class="flex items-center space-x-3 text-gray-400">
                        <i class="fas fa-envelope w-5"></i>
                        <span><?= htmlspecialchars($order['customer_email'] ?? 'N/A') ?></span>
                    </div>
                    <div class="flex items-center space-x-3 text-gray-400">
                        <i class="fas fa-phone w-5"></i>
                        <span><?= htmlspecialchars($order['customer_phone'] ?? 'N/A') ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Shipping Address -->
        <div class="bg-card rounded-xl border border-white/5 p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Địa chỉ giao hàng</h2>
            <div class="text-gray-400 space-y-2">
                <p class="text-white font-medium"><?= htmlspecialchars($order['customer_name']) ?></p>
                <p><?= htmlspecialchars($order['shipping_address'] ?? 'N/A') ?></p>
                <p><?= htmlspecialchars($order['customer_phone'] ?? '') ?></p>
            </div>
        </div>
        
        <!-- Payment Info -->
        <div class="bg-card rounded-xl border border-white/5 p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Thanh toán</h2>
            <div class="space-y-3">
                <?php
                $paymentMethods = [
                    'bank' => ['Chuyển khoản ngân hàng', 'fa-university', 'text-blue-400'],
                    'installment' => ['Trả góp', 'fa-credit-card', 'text-purple-400'],
                    'cod' => ['Thanh toán khi nhận hàng', 'fa-money-bill', 'text-success'],
                ];
                $payment = $order['payment_method'] ?? 'cod';
                $paymentInfo = $paymentMethods[$payment] ?? $paymentMethods['cod'];
                ?>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center <?= $paymentInfo[2] ?>">
                        <i class="fas <?= $paymentInfo[1] ?>"></i>
                    </div>
                    <div>
                        <p class="text-white font-medium"><?= $paymentInfo[0] ?></p>
                        <p class="text-gray-500 text-sm"><?= number_format($order['total_amount'], 0, ',', '.') ?>đ</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Notes -->
        <?php if (!empty($order['notes'])): ?>
        <div class="bg-card rounded-xl border border-white/5 p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Ghi chú</h2>
            <p class="text-gray-400"><?= nl2br(htmlspecialchars($order['notes'])) ?></p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Status Update Modal -->
<div id="statusModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center p-4">
    <div class="bg-card rounded-2xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-white">Cập nhật trạng thái</h3>
            <button onclick="closeModal('statusModal')" class="text-gray-400 hover:text-white">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form method="POST">
            <input type="hidden" name="action" value="update_status">
            
            <div class="space-y-3 mb-6">
                <label class="flex items-center p-4 bg-primary rounded-xl cursor-pointer border border-white/5 hover:border-warning/30 transition-colors">
                    <input type="radio" name="status" value="pending" <?= $orderStatus === 'pending' ? 'checked' : '' ?> class="w-4 h-4 text-warning">
                    <span class="ml-3 flex items-center">
                        <span class="w-8 h-8 bg-warning/20 text-warning rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-clock"></i>
                        </span>
                        <span class="text-white">Chờ xử lý</span>
                    </span>
                </label>
                
                <label class="flex items-center p-4 bg-primary rounded-xl cursor-pointer border border-white/5 hover:border-accent/30 transition-colors">
                    <input type="radio" name="status" value="processing" <?= $orderStatus === 'processing' ? 'checked' : '' ?> class="w-4 h-4 text-accent">
                    <span class="ml-3 flex items-center">
                        <span class="w-8 h-8 bg-accent/20 text-accent rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-cog"></i>
                        </span>
                        <span class="text-white">Đang xử lý</span>
                    </span>
                </label>
                
                <label class="flex items-center p-4 bg-primary rounded-xl cursor-pointer border border-white/5 hover:border-blue-500/30 transition-colors">
                    <input type="radio" name="status" value="shipping" <?= $orderStatus === 'shipping' ? 'checked' : '' ?> class="w-4 h-4 text-blue-500">
                    <span class="ml-3 flex items-center">
                        <span class="w-8 h-8 bg-blue-500/20 text-blue-400 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-truck"></i>
                        </span>
                        <span class="text-white">Đang giao hàng</span>
                    </span>
                </label>
                
                <label class="flex items-center p-4 bg-primary rounded-xl cursor-pointer border border-white/5 hover:border-success/30 transition-colors">
                    <input type="radio" name="status" value="completed" <?= $orderStatus === 'completed' ? 'checked' : '' ?> class="w-4 h-4 text-success">
                    <span class="ml-3 flex items-center">
                        <span class="w-8 h-8 bg-success/20 text-success rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-check"></i>
                        </span>
                        <span class="text-white">Hoàn thành</span>
                    </span>
                </label>
                
                <label class="flex items-center p-4 bg-primary rounded-xl cursor-pointer border border-white/5 hover:border-danger/30 transition-colors">
                    <input type="radio" name="status" value="cancelled" <?= $orderStatus === 'cancelled' ? 'checked' : '' ?> class="w-4 h-4 text-danger">
                    <span class="ml-3 flex items-center">
                        <span class="w-8 h-8 bg-danger/20 text-danger rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-times"></i>
                        </span>
                        <span class="text-white">Đã hủy</span>
                    </span>
                </label>
            </div>
            
            <div class="flex items-center space-x-3">
                <button type="button" onclick="closeModal('statusModal')" 
                        class="flex-1 px-6 py-3 border border-white/10 rounded-xl text-gray-400 hover:text-white hover:border-white/20 transition-colors">
                    Hủy
                </button>
                <button type="submit" class="flex-1 btn-primary px-6 py-3 rounded-xl font-medium">
                    <i class="fas fa-save mr-2"></i>Cập nhật
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openStatusModal() {
    document.getElementById('statusModal').classList.remove('hidden');
    document.getElementById('statusModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    document.getElementById(id).classList.remove('flex');
    document.body.style.overflow = '';
}

// Close modal on outside click
document.getElementById('statusModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal('statusModal');
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal('statusModal');
    }
});
</script>

<?php include 'includes/footer.php'; ?>
