<?php
/**
 * Register Controller
 * Trang đăng ký - Xử lý đăng ký tài khoản
 */

// Include model
require_once __DIR__ . '/core/auth_model.php';

// Nếu đã đăng nhập, redirect về trang chủ
if (isLoggedIn()) {
    header('Location: home.php');
    exit;
}

// Xử lý đăng ký
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $error = 'Mật khẩu xác nhận không khớp';
    } elseif (!isset($_POST['agree_terms'])) {
        $error = 'Bạn cần đồng ý với điều khoản dịch vụ';
    } else {
        // Thực hiện đăng ký
        $data = [
            'fullname' => trim($_POST['fullname']),
            'email' => trim($_POST['email']),
            'phone' => trim($_POST['phone'] ?? ''),
            'password' => $_POST['password'],
        ];

        $result = registerUser($data);

        if ($result['success']) {
            // Tự động đăng nhập sau khi đăng ký
            loginUser($data['email'], $data['password']);

            // Redirect về trang chủ hoặc trang yêu cầu
            $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'home.php';
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = $result['message'];
        }
    }
}

// Set page title
$pageTitle = 'Đăng Ký - LuxuryCars';

// Load view
require_once __DIR__ . '/view/register_view.php';
