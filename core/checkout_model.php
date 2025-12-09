<?php
require_once __DIR__ . '/../db/pdo.php';

// Tạo đơn hàng mới
function createOrder($userId, $customerInfo, $cartItems, $total)
{
    global $pdo;

    try {
        $pdo->beginTransaction();

        // Tạo đơn hàng
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, customer_email, customer_phone, shipping_address, total_amount, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([
            $userId,
            $customerInfo['name'],
            $customerInfo['email'],
            $customerInfo['phone'],
            $customerInfo['address'],
            $total
        ]);

        $orderId = $pdo->lastInsertId();

        // Thêm chi tiết đơn hàng
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");

        foreach ($cartItems as $item) {
            $stmt->execute([
                $orderId,
                $item['id'],
                $item['name'],
                $item['price'],
                $item['quantity']
            ]);
        }

        $pdo->commit();

        return ['success' => true, 'order_id' => $orderId];
    } catch (PDOException $e) {
        $pdo->rollBack();
        return ['success' => false, 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()];
    }
}

// Lấy thông tin đơn hàng
function getOrderById($orderId)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Lấy chi tiết đơn hàng
function getOrderItems($orderId)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT oi.*, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Lấy đơn hàng của user
function getOrdersByUser($userId)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Cập nhật trạng thái đơn hàng
function updateOrderStatus($orderId, $status)
{
    global $pdo;

    $validStatuses = ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'];
    if (!in_array($status, $validStatuses)) {
        return ['success' => false, 'message' => 'Trạng thái không hợp lệ'];
    }

    try {
        $stmt = $pdo->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$status, $orderId]);
        return ['success' => true, 'message' => 'Đã cập nhật trạng thái'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Có lỗi xảy ra'];
    }
}

// Lấy tất cả đơn hàng (admin)
function getAllOrders($page = 1, $perPage = 20, $status = null)
{
    global $pdo;

    try {
        $offset = ($page - 1) * $perPage;
        $params = [];

        $sql = "SELECT o.*, u.fullname as user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE 1=1";

        if ($status) {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY o.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Đếm đơn hàng
function countOrders($status = null)
{
    global $pdo;

    try {
        $sql = "SELECT COUNT(*) as total FROM orders";
        $params = [];

        if ($status) {
            $sql .= " WHERE status = ?";
            $params[] = $status;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    } catch (PDOException $e) {
        return 0;
    }
}

// Thống kê doanh thu
function getRevenueStats($period = 'month')
{
    global $pdo;

    try {
        $dateFormat = $period === 'day' ? '%Y-%m-%d' : ($period === 'month' ? '%Y-%m' : '%Y');

        $stmt = $pdo->prepare("SELECT DATE_FORMAT(created_at, '$dateFormat') as period, SUM(total_amount) as revenue, COUNT(*) as orders FROM orders WHERE status = 'completed' GROUP BY period ORDER BY period DESC LIMIT 12");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}
