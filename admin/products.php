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

$pageTitle = 'Quản lý sản phẩm';
$message = '';
$messageType = '';

// Xử lý các action
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $data = [
            'name' => $_POST['name'] ?? '',
            'category_id' => $_POST['category_id'] ?? 0,
            'brand' => $_POST['brand'] ?? '',
            'model' => $_POST['model'] ?? '',
            'year' => $_POST['year'] ?? date('Y'),
            'price' => $_POST['price'] ?? 0,
            'sale_price' => $_POST['sale_price'] ?: null,
            'description' => $_POST['description'] ?? '',
            'image' => $_POST['image'] ?? '',
            'stock' => $_POST['stock'] ?? 0,
            'featured' => isset($_POST['featured']) ? 1 : 0,
            'status' => $_POST['status'] ?? 'active',
        ];
        
        if (createProduct($pdo, $data)) {
            $message = 'Thêm sản phẩm thành công!';
            $messageType = 'success';
        } else {
            $message = 'Có lỗi xảy ra, vui lòng thử lại!';
            $messageType = 'error';
        }
    }
    
    if ($action === 'update') {
        $id = $_POST['id'] ?? 0;
        $data = [
            'name' => $_POST['name'] ?? '',
            'category_id' => $_POST['category_id'] ?? 0,
            'brand' => $_POST['brand'] ?? '',
            'model' => $_POST['model'] ?? '',
            'year' => $_POST['year'] ?? date('Y'),
            'price' => $_POST['price'] ?? 0,
            'sale_price' => $_POST['sale_price'] ?: null,
            'description' => $_POST['description'] ?? '',
            'image' => $_POST['image'] ?? '',
            'stock' => $_POST['stock'] ?? 0,
            'featured' => isset($_POST['featured']) ? 1 : 0,
            'status' => $_POST['status'] ?? 'active',
        ];
        
        if (updateProduct($pdo, $id, $data)) {
            $message = 'Cập nhật sản phẩm thành công!';
            $messageType = 'success';
        } else {
            $message = 'Có lỗi xảy ra, vui lòng thử lại!';
            $messageType = 'error';
        }
    }
    
    if ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        if (deleteProduct($pdo, $id)) {
            $message = 'Xóa sản phẩm thành công!';
            $messageType = 'success';
        } else {
            $message = 'Có lỗi xảy ra, vui lòng thử lại!';
            $messageType = 'error';
        }
    }
}

// Phân trang
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;
$search = $_GET['search'] ?? '';

$totalProducts = countAllProducts($pdo, $search);
$totalPages = ceil($totalProducts / $limit);
$products = getAllProducts($pdo, $limit, $offset, $search);
$categories = getAllCategoriesAdmin($pdo);

include 'includes/header.php';
?>

<!-- Alert Message -->
<?php if ($message): ?>
<div class="alert-dismissible mb-6 p-4 rounded-xl <?= $messageType === 'success' ? 'bg-success/20 border border-success/30 text-success' : 'bg-danger/20 border border-danger/30 text-danger' ?> transition-all duration-300">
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
        <h1 class="text-2xl font-bold text-white">Quản lý sản phẩm</h1>
        <p class="text-gray-400">Tổng cộng <?= $totalProducts ?> sản phẩm</p>
    </div>
    <button onclick="openModal('createModal')" class="btn-primary px-6 py-3 rounded-xl font-medium flex items-center space-x-2">
        <i class="fas fa-plus"></i>
        <span>Thêm sản phẩm</span>
    </button>
</div>

<!-- Filters -->
<div class="bg-card rounded-xl p-4 mb-6 border border-white/5">
    <form method="GET" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <div class="relative">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
                       placeholder="Tìm kiếm sản phẩm..."
                       class="w-full bg-primary border border-white/10 rounded-lg pl-10 pr-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
            </div>
        </div>
        <button type="submit" class="bg-accent hover:bg-accent/80 px-6 py-2.5 rounded-lg font-medium transition-colors">
            <i class="fas fa-filter mr-2"></i>Lọc
        </button>
    </form>
</div>

<!-- Products Table -->
<div class="bg-card rounded-xl border border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left text-gray-400 text-sm border-b border-white/5">
                    <th class="px-6 py-4 font-medium">ID</th>
                    <th class="px-6 py-4 font-medium">Sản phẩm</th>
                    <th class="px-6 py-4 font-medium">Danh mục</th>
                    <th class="px-6 py-4 font-medium">Giá</th>
                    <th class="px-6 py-4 font-medium">Kho</th>
                    <th class="px-6 py-4 font-medium">Trạng thái</th>
                    <th class="px-6 py-4 font-medium">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-car text-4xl mb-3 block"></i>
                        <p>Chưa có sản phẩm nào</p>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($products as $product): ?>
                <tr class="table-row border-b border-white/5">
                    <td class="px-6 py-4 text-gray-400">#<?= $product['id'] ?></td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-primary rounded-lg overflow-hidden flex-shrink-0">
                                <?php if ($product['image']): ?>
                                <img src="<?= htmlspecialchars($product['image']) ?>" alt="" class="w-full h-full object-cover">
                                <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-gray-600">
                                    <i class="fas fa-car"></i>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <p class="text-white font-medium"><?= htmlspecialchars($product['name']) ?></p>
                                <p class="text-gray-500 text-sm"><?= htmlspecialchars($product['brand'] . ' ' . $product['model']) ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-400">
                        <?= htmlspecialchars($product['category_name'] ?? 'Chưa phân loại') ?>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($product['sale_price']): ?>
                        <p class="text-success font-medium"><?= number_format($product['sale_price'], 0, ',', '.') ?>đ</p>
                        <p class="text-gray-500 text-sm line-through"><?= number_format($product['price'], 0, ',', '.') ?>đ</p>
                        <?php else: ?>
                        <p class="text-white font-medium"><?= number_format($product['price'], 0, ',', '.') ?>đ</p>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <span class="<?= $product['stock'] > 0 ? 'text-success' : 'text-danger' ?>">
                            <?= $product['stock'] ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($product['status'] === 'active'): ?>
                        <span class="px-3 py-1 bg-success/20 text-success rounded-full text-xs font-medium">Hoạt động</span>
                        <?php else: ?>
                        <span class="px-3 py-1 bg-gray-500/20 text-gray-400 rounded-full text-xs font-medium">Ẩn</span>
                        <?php endif; ?>
                        <?php if ($product['featured']): ?>
                        <span class="px-3 py-1 bg-warning/20 text-warning rounded-full text-xs font-medium ml-1">Nổi bật</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <button onclick="openEditModal(<?= htmlspecialchars(json_encode($product)) ?>)" 
                                    class="w-8 h-8 bg-accent/10 text-accent rounded-lg flex items-center justify-center hover:bg-accent/20 transition-colors"
                                    title="Sửa">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <button onclick="confirmDelete(<?= $product['id'] ?>, '<?= htmlspecialchars($product['name']) ?>')" 
                                    class="w-8 h-8 bg-danger/10 text-danger rounded-lg flex items-center justify-center hover:bg-danger/20 transition-colors"
                                    title="Xóa">
                                <i class="fas fa-trash text-sm"></i>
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
            Hiển thị <?= $offset + 1 ?> - <?= min($offset + $limit, $totalProducts) ?> / <?= $totalProducts ?>
        </p>
        <div class="flex items-center space-x-2">
            <?php if ($page > 1): ?>
            <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>" 
               class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-accent/20 transition-colors">
                <i class="fas fa-chevron-left"></i>
            </a>
            <?php endif; ?>
            
            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
            <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" 
               class="w-10 h-10 rounded-lg flex items-center justify-center transition-colors <?= $i === $page ? 'bg-accent text-white' : 'bg-primary text-gray-400 hover:text-white hover:bg-accent/20' ?>">
                <?= $i ?>
            </a>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
            <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>" 
               class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-accent/20 transition-colors">
                <i class="fas fa-chevron-right"></i>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Create Modal -->
<div id="createModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center p-4">
    <div class="bg-card rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-white/5 flex items-center justify-between sticky top-0 bg-card">
            <h3 class="text-xl font-bold text-white">Thêm sản phẩm mới</h3>
            <button onclick="closeModal('createModal')" class="text-gray-400 hover:text-white">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="action" value="create">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-gray-400 text-sm mb-2">Tên sản phẩm *</label>
                    <input type="text" name="name" required
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Danh mục *</label>
                    <select name="category_id" required
                            class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                        <option value="">Chọn danh mục</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Hãng xe *</label>
                    <input type="text" name="brand" required
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Model</label>
                    <input type="text" name="model"
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Năm sản xuất</label>
                    <input type="number" name="year" value="<?= date('Y') ?>" min="1900" max="<?= date('Y') + 1 ?>"
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Giá (VNĐ) *</label>
                    <input type="number" name="price" required min="0"
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Giá khuyến mãi</label>
                    <input type="number" name="sale_price" min="0"
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Số lượng tồn kho</label>
                    <input type="number" name="stock" value="1" min="0"
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Trạng thái</label>
                    <select name="status"
                            class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                        <option value="active">Hoạt động</option>
                        <option value="inactive">Ẩn</option>
                    </select>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-gray-400 text-sm mb-2">URL Hình ảnh</label>
                    <input type="url" name="image" placeholder="https://..."
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-gray-400 text-sm mb-2">Mô tả</label>
                    <textarea name="description" rows="4"
                              class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none resize-none"></textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" name="featured" class="w-5 h-5 rounded bg-primary border-white/10 text-accent focus:ring-accent">
                        <span class="text-gray-400">Sản phẩm nổi bật</span>
                    </label>
                </div>
            </div>
            
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-white/5">
                <button type="button" onclick="closeModal('createModal')" 
                        class="px-6 py-2.5 border border-white/10 rounded-xl text-gray-400 hover:text-white hover:border-white/20 transition-colors">
                    Hủy
                </button>
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl font-medium">
                    <i class="fas fa-plus mr-2"></i>Thêm sản phẩm
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center p-4">
    <div class="bg-card rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-white/5 flex items-center justify-between sticky top-0 bg-card">
            <h3 class="text-xl font-bold text-white">Chỉnh sửa sản phẩm</h3>
            <button onclick="closeModal('editModal')" class="text-gray-400 hover:text-white">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form method="POST" id="editForm" class="p-6 space-y-4">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-gray-400 text-sm mb-2">Tên sản phẩm *</label>
                    <input type="text" name="name" id="edit_name" required
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Danh mục *</label>
                    <select name="category_id" id="edit_category_id" required
                            class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                        <option value="">Chọn danh mục</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Hãng xe *</label>
                    <input type="text" name="brand" id="edit_brand" required
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Model</label>
                    <input type="text" name="model" id="edit_model"
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Năm sản xuất</label>
                    <input type="number" name="year" id="edit_year" min="1900" max="<?= date('Y') + 1 ?>"
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Giá (VNĐ) *</label>
                    <input type="number" name="price" id="edit_price" required min="0"
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Giá khuyến mãi</label>
                    <input type="number" name="sale_price" id="edit_sale_price" min="0"
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Số lượng tồn kho</label>
                    <input type="number" name="stock" id="edit_stock" min="0"
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Trạng thái</label>
                    <select name="status" id="edit_status"
                            class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                        <option value="active">Hoạt động</option>
                        <option value="inactive">Ẩn</option>
                    </select>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-gray-400 text-sm mb-2">URL Hình ảnh</label>
                    <input type="url" name="image" id="edit_image" placeholder="https://..."
                           class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-gray-400 text-sm mb-2">Mô tả</label>
                    <textarea name="description" id="edit_description" rows="4"
                              class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none resize-none"></textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" name="featured" id="edit_featured" class="w-5 h-5 rounded bg-primary border-white/10 text-accent focus:ring-accent">
                        <span class="text-gray-400">Sản phẩm nổi bật</span>
                    </label>
                </div>
            </div>
            
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-white/5">
                <button type="button" onclick="closeModal('editModal')" 
                        class="px-6 py-2.5 border border-white/10 rounded-xl text-gray-400 hover:text-white hover:border-white/20 transition-colors">
                    Hủy
                </button>
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl font-medium">
                    <i class="fas fa-save mr-2"></i>Lưu thay đổi
                </button>
            </div>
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
                <i class="fas fa-trash text-danger text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">Xác nhận xóa</h3>
            <p class="text-gray-400 mb-6">Bạn có chắc chắn muốn xóa sản phẩm <span id="delete_name" class="text-white font-medium"></span>?</p>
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

function openEditModal(product) {
    document.getElementById('edit_id').value = product.id;
    document.getElementById('edit_name').value = product.name;
    document.getElementById('edit_category_id').value = product.category_id;
    document.getElementById('edit_brand').value = product.brand;
    document.getElementById('edit_model').value = product.model || '';
    document.getElementById('edit_year').value = product.year || '';
    document.getElementById('edit_price').value = product.price;
    document.getElementById('edit_sale_price').value = product.sale_price || '';
    document.getElementById('edit_stock').value = product.stock;
    document.getElementById('edit_status').value = product.status;
    document.getElementById('edit_image').value = product.image || '';
    document.getElementById('edit_description').value = product.description || '';
    document.getElementById('edit_featured').checked = product.featured == 1;
    
    openModal('editModal');
}

function confirmDelete(id, name) {
    document.getElementById('delete_id').value = id;
    document.getElementById('delete_name').textContent = name;
    openModal('deleteModal');
}

// Close modal on outside click
document.querySelectorAll('#createModal, #editModal, #deleteModal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal(this.id);
        }
    });
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        ['createModal', 'editModal', 'deleteModal'].forEach(id => closeModal(id));
    }
});
</script>

<?php include 'includes/footer.php'; ?>
