<?php
require_once __DIR__ . '/../db/pdo.php';

// Lấy tất cả danh mục
function getAllCategories() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT c.*, COUNT(p.id) as product_count 
                            FROM categories c 
                            LEFT JOIN products p ON c.id = p.category_id 
                            GROUP BY c.id 
                            ORDER BY c.name ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Lấy thông tin 1 danh mục
function getCategoryById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Lấy sản phẩm theo danh mục
function getProductsByCategory($categoryId, $page = 1, $perPage = 12) {
    global $pdo;
    try {
        $offset = ($page - 1) * $perPage;
        $stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $stmt->execute([$categoryId, $perPage, $offset]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Đếm số sản phẩm trong danh mục
function countProductsByCategory($categoryId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM products WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        return $stmt->fetch()['total'];
    } catch (PDOException $e) {
        return 0;
    }
}

// Lấy danh sách thương hiệu trong danh mục
function getBrandsByCategory($categoryId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT DISTINCT brand FROM products WHERE category_id = ? ORDER BY brand ASC");
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        return [];
    }
}
