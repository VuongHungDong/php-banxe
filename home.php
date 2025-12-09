<?php
/**
 * Home Controller
 * Trang chủ - Hiển thị xe nổi bật và danh mục
 */

// Include model
require_once __DIR__ . '/core/home_model.php';

// Lấy dữ liệu
$featuredCars = getFeaturedCars(6);
$latestCars = getLatestCars(4);
$categories = getCategories();
$stats = getStatistics();

// Set page title
$pageTitle = 'LuxuryCars - Showroom Xe Hơi Cao Cấp';

// Load view
require_once __DIR__ . '/view/home_view.php';
