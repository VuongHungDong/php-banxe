<?php
/**
 * Search Controller
 * Trang tìm kiếm - Tìm kiếm và lọc sản phẩm
 */

// Include models
require_once __DIR__ . '/core/search_model.php';
require_once __DIR__ . '/core/category_model.php';

// Lấy các tham số tìm kiếm
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 12;

// Lấy các bộ lọc
$filters = [
    'category_id' => isset($_GET['category_id']) ? (int)$_GET['category_id'] : null,
    'brand' => isset($_GET['brand']) ? trim($_GET['brand']) : null,
    'min_price' => isset($_GET['min_price']) ? (float)$_GET['min_price'] : null,
    'max_price' => isset($_GET['max_price']) ? (float)$_GET['max_price'] : null,
    'year' => isset($_GET['year']) ? (int)$_GET['year'] : null,
    'sort' => isset($_GET['sort']) ? trim($_GET['sort']) : 'created_at',
    'order' => isset($_GET['order']) ? trim($_GET['order']) : 'DESC',
];

// Thực hiện tìm kiếm nếu có từ khóa hoặc bộ lọc
if (!empty($keyword) || !empty(array_filter($filters))) {
    $searchResults = searchProducts($keyword, $filters, $page, $perPage);
    $totalResults = countSearchResults($keyword, $filters);
    $totalPages = ceil($totalResults / $perPage);
}

// Lấy dữ liệu cho bộ lọc
$allCategories = getAllCategories();
$allBrands = getAllBrands();
$priceRange = getPriceRange();
$years = getYears();

// Set page title
if (!empty($keyword)) {
    $pageTitle = 'Tìm kiếm: ' . htmlspecialchars($keyword) . ' - LuxuryCars';
} else {
    $pageTitle = 'Tìm Kiếm Xe - LuxuryCars';
}

// Load view
require_once __DIR__ . '/view/search_view.php';
