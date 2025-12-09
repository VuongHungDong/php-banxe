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

$pageTitle = 'Cài đặt hệ thống';
$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $settings = $_POST['settings'] ?? [];

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");

        foreach ($settings as $key => $value) {
            $group = 'general';
            if (strpos($key, 'contact') !== false)
                $group = 'contact';
            if (strpos($key, 'social') !== false)
                $group = 'social';

            $stmt->execute([$key, $value, $group, $value]);
        }

        $pdo->commit();
        $message = 'Cập nhật cài đặt thành công!';
        $messageType = 'success';
    } catch (PDOException $e) {
        $pdo->rollBack();
        $message = 'Có lỗi xảy ra: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Get current settings
$stmt = $pdo->query("SELECT * FROM settings");
$currentSettings = [];
while ($row = $stmt->fetch()) {
    $currentSettings[$row['setting_key']] = $row['setting_value'];
}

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
    <h1 class="text-2xl font-bold text-white">Cài đặt hệ thống</h1>
    <p class="text-gray-400">Quản lý thông tin và cấu hình website</p>
</div>

<form method="POST" class="max-w-4xl">
    <!-- General Settings -->
    <div class="bg-card rounded-xl border border-white/5 p-6 mb-6">
        <h2 class="text-lg font-semibold text-white mb-6 flex items-center">
            <i class="fas fa-globe mr-3 text-accent"></i>
            Thông tin chung
        </h2>

        <div class="space-y-4">
            <div>
                <label class="block text-gray-400 text-sm mb-2">Tên website</label>
                <input type="text" name="settings[site_title]"
                    value="<?= htmlspecialchars($currentSettings['site_title'] ?? '') ?>"
                    class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-400 text-sm mb-2">Mô tả (Meta Description)</label>
                <textarea name="settings[site_description]" rows="3"
                    class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none"><?= htmlspecialchars($currentSettings['site_description'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <!-- Contact Info -->
    <div class="bg-card rounded-xl border border-white/5 p-6 mb-6">
        <h2 class="text-lg font-semibold text-white mb-6 flex items-center">
            <i class="fas fa-address-card mr-3 text-success"></i>
            Thông tin liên hệ
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-400 text-sm mb-2">Email liên hệ</label>
                <input type="email" name="settings[site_email]"
                    value="<?= htmlspecialchars($currentSettings['site_email'] ?? '') ?>"
                    class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-400 text-sm mb-2">Số điện thoại</label>
                <input type="text" name="settings[site_phone]"
                    value="<?= htmlspecialchars($currentSettings['site_phone'] ?? '') ?>"
                    class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-400 text-sm mb-2">Địa chỉ</label>
                <input type="text" name="settings[site_address]"
                    value="<?= htmlspecialchars($currentSettings['site_address'] ?? '') ?>"
                    class="w-full bg-primary border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-accent focus:outline-none">
            </div>
        </div>
    </div>

    <!-- Social Media -->
    <div class="bg-card rounded-xl border border-white/5 p-6 mb-8">
        <h2 class="text-lg font-semibold text-white mb-6 flex items-center">
            <i class="fas fa-share-alt mr-3 text-blue-400"></i>
            Mạng xã hội
        </h2>

        <div class="space-y-4">
            <div>
                <label class="block text-gray-400 text-sm mb-2">Facebook URL</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"><i
                            class="fab fa-facebook-f"></i></span>
                    <input type="url" name="settings[social_facebook]"
                        value="<?= htmlspecialchars($currentSettings['social_facebook'] ?? '') ?>"
                        class="w-full bg-primary border border-white/10 rounded-lg pl-10 pr-4 py-2.5 text-white focus:border-accent focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-gray-400 text-sm mb-2">Instagram URL</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"><i
                            class="fab fa-instagram"></i></span>
                    <input type="url" name="settings[social_instagram]"
                        value="<?= htmlspecialchars($currentSettings['social_instagram'] ?? '') ?>"
                        class="w-full bg-primary border border-white/10 rounded-lg pl-10 pr-4 py-2.5 text-white focus:border-accent focus:outline-none">
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end">
        <button type="submit" class="btn-primary px-8 py-3 rounded-xl font-medium flex items-center">
            <i class="fas fa-save mr-2"></i>Lưu cài đặt
        </button>
    </div>
</form>

<?php include 'includes/footer.php'; ?>