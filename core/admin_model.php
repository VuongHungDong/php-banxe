<?php
// Admin Model - Quản lý Admin Panel

// Thống kê tổng quan
function getDashboardStats($pdo)
{
    try {
        $stats = [];

        // Tổng doanh thu
        $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE status = 'completed'");
        $stats['total_revenue'] = $stmt->fetch()['total'];

        // Đơn hàng hôm nay
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = CURDATE()");
        $stats['today_orders'] = $stmt->fetch()['total'];

        // Tổng đơn hàng
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM orders");
        $stats['total_orders'] = $stmt->fetch()['total'];

        // Đơn chờ xử lý
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'");
        $stats['pending_orders'] = $stmt->fetch()['total'];

        // Tổng sản phẩm
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM products");
        $stats['total_products'] = $stmt->fetch()['total'];

        // Tổng người dùng
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
        $stats['total_users'] = $stmt->fetch()['total'];

        // Tổng danh mục
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM categories");
        $stats['total_categories'] = $stmt->fetch()['total'];

        return $stats;
    } catch (PDOException $e) {
        return [
            'total_revenue' => 0,
            'today_orders' => 0,
            'total_orders' => 0,
            'pending_orders' => 0,
            'total_products' => 0,
            'total_users' => 0,
            'total_categories' => 0
        ];
    }
}

// Đơn hàng gần đây
function getRecentOrders($pdo, $limit = 5)
{
    try {
        $stmt = $pdo->prepare("SELECT o.*, o.customer_name, o.customer_email 
                              FROM orders o 
                              ORDER BY o.created_at DESC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Sản phẩm bán chạy
function getTopProducts($pdo, $limit = 5)
{
    try {
        $stmt = $pdo->prepare("SELECT p.*, 
                                     COALESCE(SUM(oi.quantity), 0) as total_sold,
                                     COALESCE(SUM(oi.quantity * oi.price), 0) as revenue
                              FROM products p 
                              LEFT JOIN order_items oi ON p.id = oi.product_id 
                              LEFT JOIN orders o ON oi.order_id = o.id AND o.status = 'completed'
                              GROUP BY p.id 
                              ORDER BY total_sold DESC 
                              LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Doanh thu theo tháng
function getMonthlyRevenue($pdo, $months = 12)
{
    try {
        $stmt = $pdo->prepare("SELECT MONTH(created_at) as month, 
                                     COALESCE(SUM(total_amount), 0) as revenue 
                              FROM orders 
                              WHERE status = 'completed' 
                                AND YEAR(created_at) = YEAR(NOW())
                              GROUP BY MONTH(created_at) 
                              ORDER BY month ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// ========== PRODUCTS MANAGEMENT ==========

function getAllProducts($pdo, $limit = 20, $offset = 0, $search = '')
{
    try {
        $params = [];

        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";

        if ($search) {
            $sql .= " AND (p.name LIKE ? OR p.brand LIKE ? OR p.model LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $sql .= " ORDER BY p.id DESC LIMIT {$limit} OFFSET {$offset}";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function countAllProducts($pdo, $search = '')
{
    try {
        $params = [];
        $sql = "SELECT COUNT(*) as total FROM products WHERE 1=1";

        if ($search) {
            $sql .= " AND (name LIKE ? OR brand LIKE ? OR model LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    } catch (PDOException $e) {
        return 0;
    }
}

function createProduct($pdo, $data)
{
    try {
        $stmt = $pdo->prepare("INSERT INTO products 
                              (category_id, name, brand, model, year, price, sale_price, description, image, stock, featured, status, created_at) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        return $stmt->execute([
            $data['category_id'],
            $data['name'],
            $data['brand'] ?? '',
            $data['model'] ?? '',
            $data['year'] ?? date('Y'),
            $data['price'],
            $data['sale_price'] ?? null,
            $data['description'] ?? '',
            $data['image'] ?? '',
            $data['stock'] ?? 1,
            $data['featured'] ?? 0,
            $data['status'] ?? 'active'
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function updateProduct($pdo, $id, $data)
{
    try {
        $stmt = $pdo->prepare("UPDATE products SET 
                              category_id = ?, name = ?, brand = ?, model = ?, year = ?, 
                              price = ?, sale_price = ?, description = ?, image = ?, 
                              stock = ?, featured = ?, status = ?
                              WHERE id = ?");
        return $stmt->execute([
            $data['category_id'],
            $data['name'],
            $data['brand'] ?? '',
            $data['model'] ?? '',
            $data['year'] ?? date('Y'),
            $data['price'],
            $data['sale_price'] ?? null,
            $data['description'] ?? '',
            $data['image'] ?? '',
            $data['stock'] ?? 1,
            $data['featured'] ?? 0,
            $data['status'] ?? 'active',
            $id
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function deleteProduct($pdo, $id)
{
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        return false;
    }
}

// ========== CATEGORIES MANAGEMENT ==========

function getAllCategoriesAdmin($pdo)
{
    try {
        $stmt = $pdo->query("SELECT c.*, 
                                   (SELECT COUNT(*) FROM products WHERE category_id = c.id) as product_count 
                            FROM categories c 
                            ORDER BY c.name ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function createCategory($pdo, $data)
{
    try {
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description, image, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        return $stmt->execute([
            $data['name'],
            $data['slug'] ?? '',
            $data['description'] ?? '',
            $data['image'] ?? '',
            $data['status'] ?? 'active'
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function updateCategory($pdo, $id, $data)
{
    try {
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, description = ?, image = ?, status = ? WHERE id = ?");
        return $stmt->execute([
            $data['name'],
            $data['slug'] ?? '',
            $data['description'] ?? '',
            $data['image'] ?? '',
            $data['status'] ?? 'active',
            $id
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

function deleteCategory($pdo, $id)
{
    try {
        // Check if category has products
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetch()['count'] > 0) {
            return false; // Cannot delete category with products
        }

        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        return false;
    }
}

// ========== ORDERS MANAGEMENT ==========

function getAllOrdersAdmin($pdo, $limit = 20, $offset = 0, $status = '')
{
    try {
        $params = [];
        $sql = "SELECT o.*, 
                       (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
                FROM orders o WHERE 1=1";

        if ($status) {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY o.created_at DESC LIMIT {$limit} OFFSET {$offset}";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function countAllOrdersAdmin($pdo, $status = '')
{
    try {
        $params = [];
        $sql = "SELECT COUNT(*) as total FROM orders WHERE 1=1";

        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    } catch (PDOException $e) {
        return 0;
    }
}

function getOrderStatusCounts($pdo)
{
    try {
        $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM orders GROUP BY status");
        $result = [];
        while ($row = $stmt->fetch()) {
            $result[$row['status']] = $row['count'];
        }
        return $result;
    } catch (PDOException $e) {
        return [];
    }
}

// ========== USERS MANAGEMENT ==========

function getAllUsersAdmin($pdo, $limit = 20, $offset = 0, $search = '', $role = '')
{
    try {
        $params = [];
        $sql = "SELECT * FROM users WHERE 1=1";

        if ($search) {
            $sql .= " AND (fullname LIKE ? OR email LIKE ? OR phone LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        if ($role) {
            $sql .= " AND role = ?";
            $params[] = $role;
        }

        $sql .= " ORDER BY created_at DESC LIMIT {$limit} OFFSET {$offset}";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function countAllUsersAdmin($pdo, $search = '', $role = '')
{
    try {
        $params = [];
        $sql = "SELECT COUNT(*) as total FROM users WHERE 1=1";

        if ($search) {
            $sql .= " AND (fullname LIKE ? OR email LIKE ? OR phone LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        if ($role) {
            $sql .= " AND role = ?";
            $params[] = $role;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    } catch (PDOException $e) {
        return 0;
    }
}
