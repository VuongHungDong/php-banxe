<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ob_start(); // Start buffering to catch any stray output

/**
 * Cart Controller
 * Trang giỏ hàng - Quản lý giỏ hàng
 */

// Include model
require_once __DIR__ . '/core/cart_model.php';

// Xử lý các action AJAX
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Clear any previous output (whitespace, warnings, etc) to ensure clean JSON
    while (ob_get_level())
        ob_end_clean();

    header('Content-Type: application/json');

    try {
        switch ($action) {
            case 'add':
                $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
                $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;
                echo json_encode(addToCart($productId, $quantity));
                break;

            case 'update':
                $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
                $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;
                echo json_encode(updateCartQuantity($productId, $quantity));
                break;

            case 'remove':
                $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
                echo json_encode(removeFromCart($productId));
                break;

            case 'clear':
                echo json_encode(clearCart());
                break;

            default:
                echo json_encode(['success' => false, 'message' => 'Invalid action']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// Lấy thông tin giỏ hàng
$cartDetails = getCartDetails();
$cartCount = getCartCount();

// Set page title
$pageTitle = 'Giỏ Hàng - LuxuryCars';

// Load view
require_once __DIR__ . '/view/cart_view.php';
?>