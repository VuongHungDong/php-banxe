<?php
session_start();
require_once '../db/pdo.php';
require_once '../core/admin_model.php';
require_once '../core/checkout_model.php';
require_once '../core/auth_model.php';

// Kiểm tra quyền admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Quản lý đơn hàng';
$message = '';
$messageType = '';

// Xử lý cập nhật trạng thái
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_status') {
        $id = $_POST['id'] ?? 0;
        $status = $_POST['status'] ?? '';

        if (updateOrderStatus($id, $status)) {
            $message = 'Cập nhật trạng thái đơn hàng thành công!';
            $messageType = 'success';
        } else {
            $message = 'Có lỗi xảy ra, vui lòng thử lại!';
            $messageType = 'error';
        }
    }
}

// Phân trang và filter
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 15;
$offset = ($page - 1) * $limit;
$status = $_GET['status'] ?? '';

// Lấy danh sách đơn hàng
$orders = getAllOrdersAdmin($pdo, $limit, $offset, $status);
$totalOrders = countAllOrdersAdmin($pdo, $status);
$totalPages = ceil($totalOrders / $limit);

// Đếm số đơn theo trạng thái
$statusCounts = getOrderStatusCounts($pdo);

include 'includes/header.php';
?>

<!-- Alert Message -->
<?php if ($message): ?>
    <div
        class="alert-dismissible mb-6 p-4 rounded-xl <?= $messageType === 'success' ? 'bg-success/20 border border-success/30 text-success' : 'bg-danger/20 border border-danger/30 text-danger' ?> transition-all duration-300">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <i class="fas <?= $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
                <span><?= $message ?></span>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="hover:opacity-70">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
<?php endif; ?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-white">Quản lý đơn hàng</h1>
    <p class="text-gray-400">Tổng cộng <?= $totalOrders ?> đơn hàng</p>
</div>

<!-- Status Tabs -->
<div class="flex flex-wrap gap-2 mb-6">
    <a href="orders.php"
        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= empty($status) ? 'bg-accent text-white' : 'bg-card text-gray-400 hover:text-white border border-white/5' ?>">
        Tất cả (<?= array_sum($statusCounts) ?>)
    </a>
    <a href="orders.php?status=pending"
        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $status === 'pending' ? 'bg-warning text-white' : 'bg-card text-gray-400 hover:text-white border border-white/5' ?>">
        <i class="fas fa-clock mr-1"></i>Chờ xử lý (<?= $statusCounts['pending'] ?? 0 ?>)
    </a>
    <a href="orders.php?status=processing"
        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $status === 'processing' ? 'bg-accent text-white' : 'bg-card text-gray-400 hover:text-white border border-white/5' ?>">
        <i class="fas fa-cog mr-1"></i>Đang xử lý (<?= $statusCounts['processing'] ?? 0 ?>)
    </a>
    <a href="orders.php?status=shipping"
        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $status === 'shipping' ? 'bg-blue-500 text-white' : 'bg-card text-gray-400 hover:text-white border border-white/5' ?>">
        <i class="fas fa-truck mr-1"></i>Đang giao (<?= $statusCounts['shipping'] ?? 0 ?>)
    </a>
    <a href="orders.php?status=completed"
        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $status === 'completed' ? 'bg-success text-white' : 'bg-card text-gray-400 hover:text-white border border-white/5' ?>">
        <i class="fas fa-check mr-1"></i>Hoàn thành (<?= $statusCounts['completed'] ?? 0 ?>)
    </a>
    <a href="orders.php?status=cancelled"
        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $status === 'cancelled' ? 'bg-danger text-white' : 'bg-card text-gray-400 hover:text-white border border-white/5' ?>">
        <i class="fas fa-times mr-1"></i>Đã hủy (<?= $statusCounts['cancelled'] ?? 0 ?>)
    </a>
</div>

<!-- Orders Table -->
<div class="bg-card rounded-xl border border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left text-gray-400 text-sm border-b border-white/5">
                    <th class="px-6 py-4 font-medium">Mã đơn</th>
                    <th class="px-6 py-4 font-medium">Khách hàng</th>
                    <th class="px-6 py-4 font-medium">Sản phẩm</th>
                    <th class="px-6 py-4 font-medium">Tổng tiền</th>
                    <th class="px-6 py-4 font-medium">Thanh toán</th>
                    <th class="px-6 py-4 font-medium">Trạng thái</th>
                    <th class="px-6 py-4 font-medium">Ngày đặt</th>
                    <th class="px-6 py-4 font-medium">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-3 block"></i>
                            <p>Không có đơn hàng nào</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr class="table-row border-b border-white/5">
                            <td class="px-6 py-4">
                                <span class="text-white font-medium">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="text-white"><?= htmlspecialchars($order['customer_name']) ?></p>
                                    <p class="text-gray-500 text-sm"><?= htmlspecialchars($order['customer_phone'] ?? '') ?></p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-400">
                                <?= $order['item_count'] ?? 1 ?> sản phẩm
                            </td>
                            <td class="px-6 py-4 text-white font-medium">
                                <?= number_format($order['total_amount'], 0, ',', '.') ?>đ
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                $paymentLabels = [
                                    'bank' => ['Chuyển khoản', 'text-blue-400'],
                                    'installment' => ['Trả góp', 'text-purple-400'],
                                    'cod' => ['COD', 'text-warning'],
                                ];
                                $payment = $order['payment_method'] ?? 'cod';
                                ?>
                                <span class="<?= $paymentLabels[$payment][1] ?? 'text-gray-400' ?>">
                                    <?= $paymentLabels[$payment][0] ?? 'N/A' ?>
                                </span>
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
                                $orderStatus = $order['status'] ?? 'pending';
                                ?>
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-medium <?= $statusClasses[$orderStatus] ?? $statusClasses['pending'] ?>">
                                    <?= $statusLabels[$orderStatus] ?? 'Chờ xử lý' ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-sm">
                                <?= date('d/m/Y', strtotime($order['created_at'])) ?>
                                <span class="block text-xs"><?= date('H:i', strtotime($order['created_at'])) ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <a href="order-detail.php?id=<?= $order['id'] ?>"
                                        class="w-8 h-8 bg-accent/10 text-accent rounded-lg flex items-center justify-center hover:bg-accent/20 transition-colors"
                                        title="Xem chi tiết">
                                        <i class="fas fa-eye text-sm"></i>
                                    </a>
                                    <button onclick="openStatusModal(<?= $order['id'] ?>, '<?= $orderStatus ?>')"
                                        class="w-8 h-8 bg-success/10 text-success rounded-lg flex items-center justify-center hover:bg-success/20 transition-colors"
                                        title="Cập nhật trạng thái">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <div class="p-4 border-t border-white/5 flex items-center justify-between">
            <p class="text-gray-400 text-sm">
                Hiển thị <?= $offset + 1 ?> - <?= min($offset + $limit, $totalOrders) ?> / <?= $totalOrders ?>
            </p>
            <div class="flex items-center space-x-2">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&status=<?= urlencode($status) ?>"
                        class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-accent/20 transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <a href="?page=<?= $i ?>&status=<?= urlencode($status) ?>"
                        class="w-10 h-10 rounded-lg flex items-center justify-center transition-colors <?= $i === $page ? 'bg-accent text-white' : 'bg-primary text-gray-400 hover:text-white hover:bg-accent/20' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>&status=<?= urlencode($status) ?>"
                        class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-accent/20 transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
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
            <input type="hidden" name="id" id="status_order_id">

            <div class="space-y-3 mb-6">
                <label
                    class="flex items-center p-4 bg-primary rounded-xl cursor-pointer border border-white/5 hover:border-warning/30 transition-colors">
                    <input type="radio" name="status" value="pending" class="w-4 h-4 text-warning">
                    <span class="ml-3 flex items-center">
                        <span
                            class="w-8 h-8 bg-warning/20 text-warning rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-clock"></i>
                        </span>
                        <span class="text-white">Chờ xử lý</span>
                    </span>
                </label>

                <label
                    class="flex items-center p-4 bg-primary rounded-xl cursor-pointer border border-white/5 hover:border-accent/30 transition-colors">
                    <input type="radio" name="status" value="processing" class="w-4 h-4 text-accent">
                    <span class="ml-3 flex items-center">
                        <span class="w-8 h-8 bg-accent/20 text-accent rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-cog"></i>
                        </span>
                        <span class="text-white">Đang xử lý</span>
                    </span>
                </label>

                <label
                    class="flex items-center p-4 bg-primary rounded-xl cursor-pointer border border-white/5 hover:border-blue-500/30 transition-colors">
                    <input type="radio" name="status" value="shipping" class="w-4 h-4 text-blue-500">
                    <span class="ml-3 flex items-center">
                        <span
                            class="w-8 h-8 bg-blue-500/20 text-blue-400 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-truck"></i>
                        </span>
                        <span class="text-white">Đang giao hàng</span>
                    </span>
                </label>

                <label
                    class="flex items-center p-4 bg-primary rounded-xl cursor-pointer border border-white/5 hover:border-success/30 transition-colors">
                    <input type="radio" name="status" value="completed" class="w-4 h-4 text-success">
                    <span class="ml-3 flex items-center">
                        <span
                            class="w-8 h-8 bg-success/20 text-success rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-check"></i>
                        </span>
                        <span class="text-white">Hoàn thành</span>
                    </span>
                </label>

                <label
                    class="flex items-center p-4 bg-primary rounded-xl cursor-pointer border border-white/5 hover:border-danger/30 transition-colors">
                    <input type="radio" name="status" value="cancelled" class="w-4 h-4 text-danger">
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
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.getElementById(id).classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.getElementById(id).classList.remove('flex');
        document.body.style.overflow = '';
    }

    function openStatusModal(orderId, currentStatus) {
        document.getElementById('status_order_id').value = orderId;

        // Check current status
        const radio = document.querySelector(`input[name="status"][value="${currentStatus}"]`);
        if (radio) radio.checked = true;

        openModal('statusModal');
    }

    // Close modal on outside click
    document.getElementById('statusModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeModal('statusModal');
        }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeModal('statusModal');
        }
    });
</script>

<?php include 'includes/footer.php'; ?>