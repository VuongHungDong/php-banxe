<?php
/**
 * Checkout Controller
 * Trang thanh toán - Xử lý đặt hàng
 */

// Include models
require_once __DIR__ . '/core/cart_model.php';
require_once __DIR__ . '/core/checkout_model.php';
require_once __DIR__ . '/core/auth_model.php';

// Kiểm tra giỏ hàng
$cartDetails = getCartDetails();

if (empty($cartDetails['items'])) {
    header('Location: cart.php');
    exit;
}

// Lấy thông tin user nếu đã đăng nhập
$currentUser = getCurrentUser();

// Xử lý đặt hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate
    $required = ['fullname', 'email', 'phone', 'address', 'city', 'district'];
    $error = null;
    
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $error = 'Vui lòng điền đầy đủ thông tin bắt buộc';
            break;
        }
    }
    
    if (!isset($_POST['agree_terms'])) {
        $error = 'Bạn cần đồng ý với điều khoản dịch vụ';
    }
    
    if (!$error) {
        // Chuẩn bị thông tin khách hàng
        $customerInfo = [
            'name' => trim($_POST['fullname']),
            'email' => trim($_POST['email']),
            'phone' => trim($_POST['phone']),
            'address' => trim($_POST['address']) . ', ' . $_POST['ward'] . ', ' . $_POST['district'] . ', ' . $_POST['city'],
        ];
        
        // Tạo đơn hàng
        $userId = $currentUser ? $currentUser['id'] : null;
        $result = createOrder($userId, $customerInfo, $cartDetails['items'], $cartDetails['total']);
        
        if ($result['success']) {
            // Xóa giỏ hàng
            clearCart();
            
            // Redirect đến trang thành công
            header('Location: checkout.php?success=1&order_id=' . $result['order_id']);
            exit;
        } else {
            $error = $result['message'];
        }
    }
}

// Kiểm tra nếu đặt hàng thành công
if (isset($_GET['success']) && $_GET['success'] == 1 && isset($_GET['order_id'])) {
    $orderId = (int)$_GET['order_id'];
    $order = getOrderById($orderId);
    $orderItems = getOrderItems($orderId);
    
    $pageTitle = 'Đặt Hàng Thành Công - LuxuryCars';
    require_once __DIR__ . '/view/checkout_success_view.php';
    exit;
}

// Set page title
$pageTitle = 'Thanh Toán - LuxuryCars';

// Load view
require_once __DIR__ . '/view/checkout_view.php';
