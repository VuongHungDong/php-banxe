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

$pageTitle = 'Quản lý người dùng';
$message = '';
$messageType = '';

// Xử lý các action
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_role') {
        $id = $_POST['id'] ?? 0;
        $role = $_POST['role'] ?? 'user';

        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        if ($stmt->execute([$role, $id])) {
            $message = 'Cập nhật quyền thành công!';
            $messageType = 'success';
        } else {
            $message = 'Có lỗi xảy ra!';
            $messageType = 'error';
        }
    }

    if ($action === 'update_status') {
        $id = $_POST['id'] ?? 0;
        $status = $_POST['status'] ?? 'active';

        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $id])) {
            $message = 'Cập nhật trạng thái thành công!';
            $messageType = 'success';
        } else {
            $message = 'Có lỗi xảy ra!';
            $messageType = 'error';
        }
    }

    if ($action === 'delete') {
        $id = $_POST['id'] ?? 0;

        // Không cho phép xóa chính mình
        if ($id == $_SESSION['user_id']) {
            $message = 'Không thể xóa tài khoản của chính bạn!';
            $messageType = 'error';
        } else {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            if ($stmt->execute([$id])) {
                $message = 'Xóa người dùng thành công!';
                $messageType = 'success';
            } else {
                $message = 'Có lỗi xảy ra!';
                $messageType = 'error';
            }
        }
    }
}

// Phân trang và tìm kiếm
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 15;
$offset = ($page - 1) * $limit;
$search = $_GET['search'] ?? '';
$roleFilter = $_GET['role'] ?? '';

// Query
$where = [];
$params = [];

if ($search) {
    $where[] = "(fullname LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($roleFilter) {
    $where[] = "role = ?";
    $params[] = $roleFilter;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("SELECT COUNT(*) FROM users $whereClause");
$stmt->execute($params);
$totalUsers = $stmt->fetchColumn();
$totalPages = ceil($totalUsers / $limit);

$stmt = $pdo->prepare("SELECT * FROM users $whereClause ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
$stmt->execute($params);
$users = $stmt->fetchAll();

// Đếm tổng số user (sử dụng hàm từ admin_model nếu có, hoặc query trực tiếp)
// Ở đây dùng query trực tiếp như cũ nhưng đã fix $where clause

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
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 space-y-4 md:space-y-0">
    <div>
        <h1 class="text-2xl font-bold text-white">Quản lý người dùng</h1>
        <p class="text-gray-400">Tổng cộng <?= $totalUsers ?> người dùng</p>
    </div>
</div>

<!-- Filters -->
<div class="bg-card rounded-xl p-4 mb-6 border border-white/5">
    <form method="GET" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <div class="relative">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                    placeholder="Tìm kiếm theo tên, email, số điện thoại..."
                    class="w-full bg-primary border border-white/10 rounded-lg pl-10 pr-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
            </div>
        </div>
        <select name="role"
            class="bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
            <option value="">Tất cả quyền</option>
            <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="user" <?= $roleFilter === 'user' ? 'selected' : '' ?>>User</option>
        </select>
        <button type="submit" class="bg-accent hover:bg-accent/80 px-6 py-2.5 rounded-lg font-medium transition-colors">
            <i class="fas fa-filter mr-2"></i>Lọc
        </button>
    </form>
</div>

<!-- Users Table -->
<div class="bg-card rounded-xl border border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left text-gray-400 text-sm border-b border-white/5">
                    <th class="px-6 py-4 font-medium">ID</th>
                    <th class="px-6 py-4 font-medium">Người dùng</th>
                    <th class="px-6 py-4 font-medium">Email</th>
                    <th class="px-6 py-4 font-medium">Điện thoại</th>
                    <th class="px-6 py-4 font-medium">Quyền</th>
                    <th class="px-6 py-4 font-medium">Trạng thái</th>
                    <th class="px-6 py-4 font-medium">Ngày tạo</th>
                    <th class="px-6 py-4 font-medium">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-users text-4xl mb-3 block"></i>
                            <p>Không tìm thấy người dùng nào</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr class="table-row border-b border-white/5">
                            <td class="px-6 py-4 text-gray-400">#<?= $user['id'] ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-10 h-10 bg-gradient-to-br from-accent to-purple-500 rounded-full flex items-center justify-center">
                                        <span
                                            class="text-white font-medium"><?= strtoupper(substr($user['fullname'], 0, 1)) ?></span>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium"><?= htmlspecialchars($user['fullname']) ?></p>
                                        <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                            <span class="text-xs text-accent">(Bạn)</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-400"><?= htmlspecialchars($user['email']) ?></td>
                            <td class="px-6 py-4 text-gray-400"><?= htmlspecialchars($user['phone'] ?? 'N/A') ?></td>
                            <td class="px-6 py-4">
                                <?php if ($user['role'] === 'admin'): ?>
                                    <span class="px-3 py-1 bg-purple-500/20 text-purple-400 rounded-full text-xs font-medium">
                                        <i class="fas fa-crown mr-1"></i>Admin
                                    </span>
                                <?php else: ?>
                                    <span
                                        class="px-3 py-1 bg-gray-500/20 text-gray-400 rounded-full text-xs font-medium">User</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php if (($user['status'] ?? 'active') === 'active'): ?>
                                    <span class="px-3 py-1 bg-success/20 text-success rounded-full text-xs font-medium">Hoạt
                                        động</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-danger/20 text-danger rounded-full text-xs font-medium">Bị khóa</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-sm">
                                <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <button onclick="openEditModal(<?= htmlspecialchars(json_encode($user)) ?>)"
                                        class="w-8 h-8 bg-accent/10 text-accent rounded-lg flex items-center justify-center hover:bg-accent/20 transition-colors"
                                        title="Chỉnh sửa">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <button
                                            onclick="confirmDelete(<?= $user['id'] ?>, '<?= htmlspecialchars($user['fullname']) ?>')"
                                            class="w-8 h-8 bg-danger/10 text-danger rounded-lg flex items-center justify-center hover:bg-danger/20 transition-colors"
                                            title="Xóa">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    <?php endif; ?>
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
                Hiển thị <?= $offset + 1 ?> - <?= min($offset + $limit, $totalUsers) ?> / <?= $totalUsers ?>
            </p>
            <div class="flex items-center space-x-2">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&role=<?= urlencode($roleFilter) ?>"
                        class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-accent/20 transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&role=<?= urlencode($roleFilter) ?>"
                        class="w-10 h-10 rounded-lg flex items-center justify-center transition-colors <?= $i === $page ? 'bg-accent text-white' : 'bg-primary text-gray-400 hover:text-white hover:bg-accent/20' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&role=<?= urlencode($roleFilter) ?>"
                        class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-accent/20 transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center p-4">
    <div class="bg-card rounded-2xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-white">Chỉnh sửa người dùng</h3>
            <button onclick="closeModal('editModal')" class="text-gray-400 hover:text-white">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <div class="text-center mb-6">
            <div
                class="w-20 h-20 bg-gradient-to-br from-accent to-purple-500 rounded-full flex items-center justify-center mx-auto mb-3">
                <span id="edit_avatar" class="text-white text-2xl font-bold"></span>
            </div>
            <p id="edit_display_name" class="text-white font-medium"></p>
            <p id="edit_display_email" class="text-gray-500 text-sm"></p>
        </div>

        <!-- Update Role Form -->
        <form method="POST" class="mb-4">
            <input type="hidden" name="action" value="update_role">
            <input type="hidden" name="id" id="edit_role_id">

            <div class="mb-4">
                <label class="block text-gray-400 text-sm mb-2">Quyền</label>
                <select name="role" id="edit_role"
                    class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" class="w-full btn-primary py-2.5 rounded-xl font-medium">
                <i class="fas fa-shield-alt mr-2"></i>Cập nhật quyền
            </button>
        </form>

        <!-- Update Status Form -->
        <form method="POST">
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="id" id="edit_status_id">

            <div class="mb-4">
                <label class="block text-gray-400 text-sm mb-2">Trạng thái</label>
                <select name="status" id="edit_status"
                    class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                    <option value="active">Hoạt động</option>
                    <option value="banned">Bị khóa</option>
                </select>
            </div>

            <button type="submit"
                class="w-full bg-warning hover:bg-warning/80 py-2.5 rounded-xl font-medium transition-colors text-white">
                <i class="fas fa-user-lock mr-2"></i>Cập nhật trạng thái
            </button>
        </form>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" method="POST" class="hidden">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="delete_id">
</form>

<!-- Confirm Delete Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center p-4">
    <div class="bg-card rounded-2xl w-full max-w-md p-6">
        <div class="text-center">
            <div class="w-16 h-16 bg-danger/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-user-slash text-danger text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">Xác nhận xóa</h3>
            <p class="text-gray-400 mb-6">Bạn có chắc chắn muốn xóa người dùng <span id="delete_name"
                    class="text-white font-medium"></span>?</p>
            <div class="flex items-center justify-center space-x-3">
                <button onclick="closeModal('deleteModal')"
                    class="px-6 py-2.5 border border-white/10 rounded-xl text-gray-400 hover:text-white hover:border-white/20 transition-colors">
                    Hủy
                </button>
                <button onclick="document.getElementById('deleteForm').submit()"
                    class="bg-danger hover:bg-danger/80 px-6 py-2.5 rounded-xl font-medium transition-colors">
                    <i class="fas fa-trash mr-2"></i>Xóa
                </button>
            </div>
        </div>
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

    function openEditModal(user) {
        document.getElementById('edit_role_id').value = user.id;
        document.getElementById('edit_status_id').value = user.id;
        document.getElementById('edit_role').value = user.role || 'user';
        document.getElementById('edit_status').value = user.status || 'active';
        document.getElementById('edit_avatar').textContent = user.fullname.charAt(0).toUpperCase();
        document.getElementById('edit_display_name').textContent = user.fullname;
        document.getElementById('edit_display_email').textContent = user.email;

        openModal('editModal');
    }

    function confirmDelete(id, name) {
        document.getElementById('delete_id').value = id;
        document.getElementById('delete_name').textContent = name;
        openModal('deleteModal');
    }

    // Close modal on outside click
    document.querySelectorAll('#editModal, #deleteModal').forEach(modal => {
        modal.addEventListener('click', function (e) {
            if (e.target === this) {
                closeModal(this.id);
            }
        });
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            ['editModal', 'deleteModal'].forEach(id => closeModal(id));
        }
    });
</script>

<?php include 'includes/footer.php'; ?>