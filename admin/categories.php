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

$pageTitle = 'Quản lý danh mục';
$message = '';
$messageType = '';

// Xử lý các action
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $data = [
            'name' => $_POST['name'] ?? '',
            'slug' => $_POST['slug'] ?? '',
            'description' => $_POST['description'] ?? '',
            'image' => $_POST['image'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ];
        
        // Tự động tạo slug nếu để trống
        if (empty($data['slug'])) {
            $data['slug'] = createSlug($data['name']);
        }
        
        if (createCategory($pdo, $data)) {
            $message = 'Thêm danh mục thành công!';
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
            'slug' => $_POST['slug'] ?? '',
            'description' => $_POST['description'] ?? '',
            'image' => $_POST['image'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ];
        
        if (empty($data['slug'])) {
            $data['slug'] = createSlug($data['name']);
        }
        
        if (updateCategory($pdo, $id, $data)) {
            $message = 'Cập nhật danh mục thành công!';
            $messageType = 'success';
        } else {
            $message = 'Có lỗi xảy ra, vui lòng thử lại!';
            $messageType = 'error';
        }
    }
    
    if ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        if (deleteCategory($pdo, $id)) {
            $message = 'Xóa danh mục thành công!';
            $messageType = 'success';
        } else {
            $message = 'Có lỗi xảy ra, vui lòng thử lại!';
            $messageType = 'error';
        }
    }
}

// Hàm tạo slug
function createSlug($string) {
    $slug = preg_replace('/[^a-zA-Z0-9\s]/', '', $string);
    $slug = strtolower(trim($slug));
    $slug = preg_replace('/\s+/', '-', $slug);
    return $slug;
}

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
        <h1 class="text-2xl font-bold text-white">Quản lý danh mục</h1>
        <p class="text-gray-400">Tổng cộng <?= count($categories) ?> danh mục</p>
    </div>
    <button onclick="openModal('createModal')" class="btn-primary px-6 py-3 rounded-xl font-medium flex items-center space-x-2">
        <i class="fas fa-plus"></i>
        <span>Thêm danh mục</span>
    </button>
</div>

<!-- Categories Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if (empty($categories)): ?>
    <div class="md:col-span-2 lg:col-span-3 bg-card rounded-xl p-12 text-center border border-white/5">
        <i class="fas fa-folder-open text-4xl text-gray-600 mb-4"></i>
        <p class="text-gray-500">Chưa có danh mục nào</p>
    </div>
    <?php else: ?>
    <?php foreach ($categories as $category): ?>
    <div class="bg-card rounded-xl border border-white/5 overflow-hidden group hover:border-accent/30 transition-all duration-300">
        <!-- Image -->
        <div class="h-40 bg-primary overflow-hidden relative">
            <?php if ($category['image']): ?>
            <img src="<?= htmlspecialchars($category['image']) ?>" alt="" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            <?php else: ?>
            <div class="w-full h-full flex items-center justify-center">
                <i class="fas fa-folder text-4xl text-gray-700"></i>
            </div>
            <?php endif; ?>
            
            <!-- Status badge -->
            <div class="absolute top-3 right-3">
                <?php if ($category['status'] === 'active'): ?>
                <span class="px-3 py-1 bg-success/90 text-white rounded-full text-xs font-medium backdrop-blur-sm">Hoạt động</span>
                <?php else: ?>
                <span class="px-3 py-1 bg-gray-500/90 text-white rounded-full text-xs font-medium backdrop-blur-sm">Ẩn</span>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Content -->
        <div class="p-5">
            <h3 class="text-lg font-semibold text-white mb-1"><?= htmlspecialchars($category['name']) ?></h3>
            <p class="text-gray-500 text-sm mb-3"><?= htmlspecialchars($category['slug']) ?></p>
            
            <?php if ($category['description']): ?>
            <p class="text-gray-400 text-sm mb-4 line-clamp-2"><?= htmlspecialchars($category['description']) ?></p>
            <?php endif; ?>
            
            <div class="flex items-center justify-between pt-4 border-t border-white/5">
                <span class="text-gray-500 text-sm">
                    <i class="fas fa-car mr-1"></i>
                    <?= $category['product_count'] ?? 0 ?> sản phẩm
                </span>
                <div class="flex items-center space-x-2">
                    <button onclick="openEditModal(<?= htmlspecialchars(json_encode($category)) ?>)" 
                            class="w-8 h-8 bg-accent/10 text-accent rounded-lg flex items-center justify-center hover:bg-accent/20 transition-colors"
                            title="Sửa">
                        <i class="fas fa-edit text-sm"></i>
                    </button>
                    <button onclick="confirmDelete(<?= $category['id'] ?>, '<?= htmlspecialchars($category['name']) ?>')" 
                            class="w-8 h-8 bg-danger/10 text-danger rounded-lg flex items-center justify-center hover:bg-danger/20 transition-colors"
                            title="Xóa">
                        <i class="fas fa-trash text-sm"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Create Modal -->
<div id="createModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center p-4">
    <div class="bg-card rounded-2xl w-full max-w-lg">
        <div class="p-6 border-b border-white/5 flex items-center justify-between">
            <h3 class="text-xl font-bold text-white">Thêm danh mục mới</h3>
            <button onclick="closeModal('createModal')" class="text-gray-400 hover:text-white">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="action" value="create">
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">Tên danh mục *</label>
                <input type="text" name="name" required
                       class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
            </div>
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">Slug (để trống sẽ tự tạo)</label>
                <input type="text" name="slug"
                       class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
            </div>
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">URL Hình ảnh</label>
                <input type="url" name="image" placeholder="https://..."
                       class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
            </div>
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">Mô tả</label>
                <textarea name="description" rows="3"
                          class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none resize-none"></textarea>
            </div>
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">Trạng thái</label>
                <select name="status"
                        class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                    <option value="active">Hoạt động</option>
                    <option value="inactive">Ẩn</option>
                </select>
            </div>
            
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-white/5">
                <button type="button" onclick="closeModal('createModal')" 
                        class="px-6 py-2.5 border border-white/10 rounded-xl text-gray-400 hover:text-white hover:border-white/20 transition-colors">
                    Hủy
                </button>
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl font-medium">
                    <i class="fas fa-plus mr-2"></i>Thêm danh mục
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center p-4">
    <div class="bg-card rounded-2xl w-full max-w-lg">
        <div class="p-6 border-b border-white/5 flex items-center justify-between">
            <h3 class="text-xl font-bold text-white">Chỉnh sửa danh mục</h3>
            <button onclick="closeModal('editModal')" class="text-gray-400 hover:text-white">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form method="POST" id="editForm" class="p-6 space-y-4">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">Tên danh mục *</label>
                <input type="text" name="name" id="edit_name" required
                       class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
            </div>
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">Slug</label>
                <input type="text" name="slug" id="edit_slug"
                       class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
            </div>
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">URL Hình ảnh</label>
                <input type="url" name="image" id="edit_image" placeholder="https://..."
                       class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none">
            </div>
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">Mô tả</label>
                <textarea name="description" id="edit_description" rows="3"
                          class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:border-accent focus:outline-none resize-none"></textarea>
            </div>
            
            <div>
                <label class="block text-gray-400 text-sm mb-2">Trạng thái</label>
                <select name="status" id="edit_status"
                        class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
                    <option value="active">Hoạt động</option>
                    <option value="inactive">Ẩn</option>
                </select>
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
            <p class="text-gray-400 mb-6">Bạn có chắc chắn muốn xóa danh mục <span id="delete_name" class="text-white font-medium"></span>?</p>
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

function openEditModal(category) {
    document.getElementById('edit_id').value = category.id;
    document.getElementById('edit_name').value = category.name;
    document.getElementById('edit_slug').value = category.slug || '';
    document.getElementById('edit_image').value = category.image || '';
    document.getElementById('edit_description').value = category.description || '';
    document.getElementById('edit_status').value = category.status;
    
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
