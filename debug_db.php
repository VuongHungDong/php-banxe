<?php
require_once 'd:/xampp/htdocs/phpbailam/db/pdo.php';

try {
    $stmt = $pdo->query("DESCRIBE users");
    echo "Columns in users table:\n";
    while ($row = $stmt->fetch()) {
        echo $row['Field'] . "\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>