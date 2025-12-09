<?php
require_once __DIR__ . '/../db/pdo.php';

// Lấy thông tin chi tiết sản phẩm
function getProductById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
                              FROM products p 
                              LEFT JOIN categories c ON p.category_id = c.id 
                              WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Lấy hình ảnh sản phẩm
function getProductImages($productId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, id ASC");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Lấy thông số kỹ thuật
function getProductSpecs($productId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM product_specs WHERE product_id = ?");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Lấy sản phẩm liên quan
function getRelatedProducts($productId, $categoryId, $limit = 4) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM products 
                              WHERE category_id = ? AND id != ? 
                              ORDER BY RAND() 
                              LIMIT ?");
        $stmt->execute([$categoryId, $productId, $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Tăng lượt xem
function incrementViewCount($productId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE products SET view_count = view_count + 1 WHERE id = ?");
        $stmt->execute([$productId]);
    } catch (PDOException $e) {
        // Silent fail
    }
}

// Lấy sản phẩm cùng thương hiệu
function getProductsByBrand($brand, $excludeId = null, $limit = 4) {
    global $pdo;
    try {
        $sql = "SELECT * FROM products WHERE brand = ?";
        $params = [$brand];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT ?";
        $params[] = $limit;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}
