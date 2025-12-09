<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/**
 * Product Controller
 * Trang chi tiết sản phẩm - Hiển thị thông tin chi tiết xe
 */

// Include model
require_once __DIR__ . '/core/product_model.php';

// Lấy ID sản phẩm
$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($productId <= 0) {
    // Không có ID hợp lệ, redirect về trang chủ
    header('Location: home.php');
    exit;
}

// Lấy thông tin sản phẩm
$product = getProductById($productId);

if (!$product) {
    // Sản phẩm không tồn tại, redirect về trang chủ
    header('Location: home.php');
    exit;
}

// Tăng lượt xem
incrementViewCount($productId);

// Lấy hình ảnh sản phẩm
$images = getProductImages($productId);

// Lấy thông số kỹ thuật
$specs = getProductSpecs($productId);

// Lấy sản phẩm liên quan
$relatedProducts = getRelatedProducts($productId, $product['category_id'], 4);

// Lấy sản phẩm cùng thương hiệu
$sameBrandProducts = getProductsByBrand($product['brand'], $productId, 4);

// Set page title
$pageTitle = $product['name'] . ' - LuxuryCars';

// Load view
require_once __DIR__ . '/view/product_view.php';
