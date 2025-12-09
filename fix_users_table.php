<?php
/**
 * Fix Users Table - Sửa cấu trúc bảng users
 * Chạy file này để sửa lỗi cột password quá ngắn
 */

require_once __DIR__ . '/db/pdo.php';

echo "<h1>Fix Users Table Structure</h1>";

try {
    // Kiểm tra cấu trúc hiện tại
    echo "<h2>Current Table Structure:</h2>";
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll();

    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";

    // Sửa các cột cần thiết
    echo "<h2>Fixing columns...</h2>";

    // Sửa cột password thành VARCHAR(255)
    try {
        $pdo->exec("ALTER TABLE users MODIFY COLUMN password VARCHAR(255) NOT NULL");
        echo "<p style='color:green'>✓ Fixed 'password' column to VARCHAR(255)</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red'>✗ Error fixing password: " . $e->getMessage() . "</p>";
    }

    // Kiểm tra và thêm cột fullname nếu chưa có
    $hasFullname = false;
    foreach ($columns as $col) {
        if ($col['Field'] === 'fullname') {
            $hasFullname = true;
            break;
        }
    }

    if (!$hasFullname) {
        try {
            $pdo->exec("ALTER TABLE users ADD COLUMN fullname VARCHAR(100) NOT NULL DEFAULT '' AFTER id");
            echo "<p style='color:green'>✓ Added 'fullname' column</p>";
        } catch (PDOException $e) {
            echo "<p style='color:red'>✗ Error adding fullname: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color:blue'>• Column 'fullname' already exists</p>";
    }

    // Kiểm tra và thêm cột phone nếu chưa có
    $hasPhone = false;
    foreach ($columns as $col) {
        if ($col['Field'] === 'phone') {
            $hasPhone = true;
            break;
        }
    }

    if (!$hasPhone) {
        try {
            $pdo->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(20) DEFAULT NULL AFTER email");
            echo "<p style='color:green'>✓ Added 'phone' column</p>";
        } catch (PDOException $e) {
            echo "<p style='color:red'>✗ Error adding phone: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color:blue'>• Column 'phone' already exists</p>";
    }

    // Hiển thị cấu trúc sau khi sửa
    echo "<h2>Updated Table Structure:</h2>";
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll();

    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<h2 style='color:green'>Done! You can now try to register again.</h2>";
    echo "<p><a href='register.php'>Go to Register page</a></p>";

} catch (PDOException $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
