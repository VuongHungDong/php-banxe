<?php
require_once __DIR__ . '/../db/pdo.php';

// Tìm kiếm sản phẩm
function searchProducts($keyword, $filters = [], $page = 1, $perPage = 12) {
    global $pdo;
    try {
        $offset = ($page - 1) * $perPage;
        $params = [];
        
        $sql = "SELECT * FROM products WHERE 1=1";
        
        // Tìm theo từ khóa
        if (!empty($keyword)) {
            $sql .= " AND (name LIKE ? OR description LIKE ? OR brand LIKE ?)";
            $searchTerm = "%{$keyword}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        // Lọc theo danh mục
        if (!empty($filters['category_id'])) {
            $sql .= " AND category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        // Lọc theo thương hiệu
        if (!empty($filters['brand'])) {
            $sql .= " AND brand = ?";
            $params[] = $filters['brand'];
        }
        
        // Lọc theo giá
        if (!empty($filters['min_price'])) {
            $sql .= " AND price >= ?";
            $params[] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $sql .= " AND price <= ?";
            $params[] = $filters['max_price'];
        }
        
        // Lọc theo năm sản xuất
        if (!empty($filters['year'])) {
            $sql .= " AND year = ?";
            $params[] = $filters['year'];
        }
        
        // Sắp xếp
        $orderBy = $filters['sort'] ?? 'created_at';
        $orderDir = $filters['order'] ?? 'DESC';
        $allowedOrder = ['price', 'name', 'created_at', 'year'];
        if (!in_array($orderBy, $allowedOrder)) {
            $orderBy = 'created_at';
        }
        $sql .= " ORDER BY {$orderBy} {$orderDir}";
        
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Đếm kết quả tìm kiếm
function countSearchResults($keyword, $filters = []) {
    global $pdo;
    try {
        $params = [];
        
        $sql = "SELECT COUNT(*) as total FROM products WHERE 1=1";
        
        if (!empty($keyword)) {
            $sql .= " AND (name LIKE ? OR description LIKE ? OR brand LIKE ?)";
            $searchTerm = "%{$keyword}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($filters['category_id'])) {
            $sql .= " AND category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['brand'])) {
            $sql .= " AND brand = ?";
            $params[] = $filters['brand'];
        }
        
        if (!empty($filters['min_price'])) {
            $sql .= " AND price >= ?";
            $params[] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $sql .= " AND price <= ?";
            $params[] = $filters['max_price'];
        }
        
        if (!empty($filters['year'])) {
            $sql .= " AND year = ?";
            $params[] = $filters['year'];
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    } catch (PDOException $e) {
        return 0;
    }
}

// Lấy danh sách thương hiệu
function getAllBrands() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT DISTINCT brand FROM products ORDER BY brand ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        return [];
    }
}

// Lấy khoảng giá
function getPriceRange() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT MIN(price) as min_price, MAX(price) as max_price FROM products");
        return $stmt->fetch();
    } catch (PDOException $e) {
        return ['min_price' => 0, 'max_price' => 0];
    }
}

// Lấy danh sách năm sản xuất
function getYears() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT DISTINCT year FROM products ORDER BY year DESC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        return [];
    }
}
