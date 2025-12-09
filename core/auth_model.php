<?php
require_once __DIR__ . '/../db/pdo.php';

// Khởi tạo session
function initSession()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Đăng ký tài khoản
function registerUser($data)
{
    global $pdo;

    // Validate
    if (empty($data['fullname']) || empty($data['email']) || empty($data['password'])) {
        return ['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin'];
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Email không hợp lệ'];
    }

    if (strlen($data['password']) < 6) {
        return ['success' => false, 'message' => 'Mật khẩu phải có ít nhất 6 ký tự'];
    }

    try {
        // Kiểm tra email đã tồn tại
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email đã được sử dụng'];
        }

        // Hash password
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        // Tạo user với fullname và phone
        $stmt = $pdo->prepare("INSERT INTO users (fullname, email, phone, password, role) VALUES (?, ?, ?, ?, 'user')");
        $stmt->execute([
            $data['fullname'],
            $data['email'],
            $data['phone'] ?? null,
            $hashedPassword
        ]);

        return ['success' => true, 'message' => 'Đăng ký thành công', 'user_id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()];
    }
}

// Đăng nhập
function loginUser($email, $password)
{
    global $pdo;
    initSession();

    if (empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Vui lòng nhập email và mật khẩu'];
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['success' => false, 'message' => 'Email không tồn tại'];
        }

        // Kiểm tra password
        $passwordMatch = false;

        // 1. Thử verify hash (cho user mới)
        if (password_verify($password, $user['password'])) {
            $passwordMatch = true;
        }
        // 2. Thử so sánh plain text (cho user cũ/import tay)
        else if ($password === $user['password']) {
            $passwordMatch = true;
        }

        if (!$passwordMatch) {
            return ['success' => false, 'message' => 'Mật khẩu không đúng'];
        }

        // Lưu thông tin vào session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['email']; // Dùng email làm tên hiển thị
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['logged_in'] = true;

        return ['success' => true, 'message' => 'Đăng nhập thành công', 'user' => $user];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Có lỗi xảy ra'];
    }
}

// Đăng xuất
function logoutUser()
{
    initSession();

    unset($_SESSION['user_id']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_name']);
    unset($_SESSION['user_role']);
    unset($_SESSION['logged_in']);

    session_destroy();

    return ['success' => true, 'message' => 'Đăng xuất thành công'];
}

// Kiểm tra đăng nhập
function isLoggedIn()
{
    initSession();
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

// Kiểm tra admin
function isAdmin()
{
    initSession();
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Lấy thông tin user hiện tại
function getCurrentUser()
{
    initSession();

    if (!isLoggedIn()) {
        return null;
    }

    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT id, email, role FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Lấy user theo ID
function getUserById($id)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT id, email, role FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Cập nhật thông tin user
function updateUser($userId, $data)
{
    global $pdo;

    try {
        $fields = [];
        $params = [];

        if (isset($data['email'])) {
            $fields[] = "email = ?";
            $params[] = $data['email'];
        }

        if (empty($fields)) {
            return ['success' => false, 'message' => 'Không có gì để cập nhật'];
        }

        $params[] = $userId;

        $stmt = $pdo->prepare("UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?");
        $stmt->execute($params);

        // Cập nhật session
        initSession();
        if (isset($data['email'])) {
            $_SESSION['user_email'] = $data['email'];
            $_SESSION['user_name'] = $data['email'];
        }

        return ['success' => true, 'message' => 'Cập nhật thành công'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Có lỗi xảy ra'];
    }
}

// Đổi mật khẩu
function changePassword($userId, $oldPassword, $newPassword)
{
    global $pdo;

    if (strlen($newPassword) < 6) {
        return ['success' => false, 'message' => 'Mật khẩu mới phải có ít nhất 6 ký tự'];
    }

    try {
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($oldPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Mật khẩu cũ không đúng'];
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $userId]);

        return ['success' => true, 'message' => 'Đổi mật khẩu thành công'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Có lỗi xảy ra'];
    }
}

// Lấy tất cả users (admin)
function getAllUsers($page = 1, $perPage = 20)
{
    global $pdo;

    try {
        $offset = ($page - 1) * $perPage;
        $stmt = $pdo->prepare("SELECT id, email, role FROM users ORDER BY id DESC LIMIT ? OFFSET ?");
        $stmt->execute([$perPage, $offset]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Đếm users
function countUsers()
{
    global $pdo;

    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
        return $stmt->fetch()['total'];
    } catch (PDOException $e) {
        return 0;
    }
}

// Xóa user (admin)
function deleteUser($userId)
{
    global $pdo;

    try {
        // Không cho xóa admin
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if ($user && $user['role'] === 'admin') {
            return ['success' => false, 'message' => 'Không thể xóa tài khoản admin'];
        }

        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);

        return ['success' => true, 'message' => 'Đã xóa người dùng'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Có lỗi xảy ra'];
    }
}
