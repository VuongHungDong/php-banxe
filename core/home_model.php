<?php
require_once __DIR__ . '/../db/pdo.php';

// Lấy danh sách xe nổi bật
function getFeaturedCars($limit = 6) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE featured = 1 ORDER BY id DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Lấy danh sách xe mới nhất
function getLatestCars($limit = 8) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Lấy danh sách danh mục
function getCategories() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Lấy thống kê
function getStatistics() {
    global $pdo;
    try {
        $stats = [];
        
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM products");
        $stats['total_cars'] = $stmt->fetch()['total'];
        
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM categories");
        $stats['total_categories'] = $stmt->fetch()['total'];
        
        $stmt = $pdo->query("SELECT COUNT(DISTINCT brand) as total FROM products");
        $stats['total_brands'] = $stmt->fetch()['total'];
        
        return $stats;
    } catch (PDOException $e) {
        return ['total_cars' => 0, 'total_categories' => 0, 'total_brands' => 0];
    }
}
