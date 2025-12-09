<?php
/**
 * Category Controller
 * Trang danh mục - Hiển thị danh mục và sản phẩm theo danh mục
 */

// Include model
require_once __DIR__ . '/core/category_model.php';

// Lấy danh mục cụ thể nếu có ID
$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 12;

if ($categoryId) {
    // Lấy thông tin danh mục
    $category = getCategoryById($categoryId);
    
    if ($category) {
        // Lấy sản phẩm trong danh mục
        $products = getProductsByCategory($categoryId, $page, $perPage);
        $totalProducts = countProductsByCategory($categoryId);
        $totalPages = ceil($totalProducts / $perPage);
        
        // Lấy danh sách thương hiệu trong danh mục
        $brands = getBrandsByCategory($categoryId);
        
        $pageTitle = $category['name'] . ' - LuxuryCars';
    } else {
        // Danh mục không tồn tại, redirect về trang danh mục
        header('Location: category.php');
        exit;
    }
} else {
    // Hiển thị tất cả danh mục
    $categories = getAllCategories();
    $pageTitle = 'Danh Mục Xe - LuxuryCars';
}

// Load view
require_once __DIR__ . '/view/category_view.php';
