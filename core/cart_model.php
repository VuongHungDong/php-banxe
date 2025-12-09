<?php
require_once __DIR__ . '/../db/pdo.php';

// Khởi tạo session giỏ hàng
function initCart() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}

// Thêm sản phẩm vào giỏ
function addToCart($productId, $quantity = 1) {
    initCart();
    global $pdo;
    
    try {
        // Kiểm tra sản phẩm tồn tại
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product) {
            return ['success' => false, 'message' => 'Sản phẩm không tồn tại'];
        }
        
        // Thêm hoặc cập nhật số lượng
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'brand' => $product['brand'],
                'quantity' => $quantity
            ];
        }
        
        return ['success' => true, 'message' => 'Đã thêm vào giỏ hàng'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Có lỗi xảy ra'];
    }
}

// Cập nhật số lượng
function updateCartQuantity($productId, $quantity) {
    initCart();
    
    if ($quantity <= 0) {
        return removeFromCart($productId);
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] = $quantity;
        return ['success' => true, 'message' => 'Đã cập nhật số lượng'];
    }
    
    return ['success' => false, 'message' => 'Sản phẩm không có trong giỏ'];
}

// Xóa sản phẩm khỏi giỏ
function removeFromCart($productId) {
    initCart();
    
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
        return ['success' => true, 'message' => 'Đã xóa khỏi giỏ hàng'];
    }
    
    return ['success' => false, 'message' => 'Sản phẩm không có trong giỏ'];
}

// Lấy giỏ hàng
function getCart() {
    initCart();
    return $_SESSION['cart'];
}

// Đếm số sản phẩm trong giỏ
function getCartCount() {
    initCart();
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

// Tính tổng tiền
function getCartTotal() {
    initCart();
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

// Xóa toàn bộ giỏ hàng
function clearCart() {
    initCart();
    $_SESSION['cart'] = [];
    return ['success' => true, 'message' => 'Đã xóa giỏ hàng'];
}

// Lấy chi tiết giỏ hàng với thông tin đầy đủ từ DB
function getCartDetails() {
    initCart();
    global $pdo;
    
    $cartItems = [];
    $subtotal = 0;
    
    foreach ($_SESSION['cart'] as $productId => $item) {
        try {
            $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
            
            if ($product) {
                $itemTotal = $product['price'] * $item['quantity'];
                $cartItems[] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'brand' => $product['brand'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'category_name' => $product['category_name'],
                    'quantity' => $item['quantity'],
                    'total' => $itemTotal
                ];
                $subtotal += $itemTotal;
            }
        } catch (PDOException $e) {
            continue;
        }
    }
    
    return [
        'items' => $cartItems,
        'subtotal' => $subtotal,
        'shipping' => 0, // Miễn phí vận chuyển
        'total' => $subtotal
    ];
}
