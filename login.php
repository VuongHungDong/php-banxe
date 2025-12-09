<?php
/**
 * Login Controller
 * Trang đăng nhập - Xử lý đăng nhập
 */

// Include model
require_once __DIR__ . '/core/auth_model.php';

// Nếu đã đăng nhập, redirect về trang chủ
if (isLoggedIn()) {
    header('Location: home.php');
    exit;
}

// Xử lý đăng nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $result = loginUser($email, $password);
    
    if ($result['success']) {
        // Redirect về trang yêu cầu hoặc trang chủ
        $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'home.php';
        
        // Nếu là admin, redirect về admin panel
        if ($result['user']['role'] === 'admin') {
            $redirect = 'admin/index.php';
        }
        
        header('Location: ' . $redirect);
        exit;
    } else {
        $error = $result['message'];
    }
}

// Kiểm tra nếu vừa đăng ký thành công
if (isset($_GET['registered'])) {
    $success = 'Đăng ký thành công! Vui lòng đăng nhập.';
}

// Set page title
$pageTitle = 'Đăng Nhập - LuxuryCars';

// Load view
require_once __DIR__ . '/view/login_view.php';
