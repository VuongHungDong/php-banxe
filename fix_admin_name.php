<?php
require_once 'd:/xampp/htdocs/phpbailam/db/pdo.php';

try {
    // Update admin fullname if empty
    $stmt = $pdo->prepare("UPDATE users SET fullname = 'Administrator' WHERE role = 'admin' AND (fullname IS NULL OR fullname = '')");
    $stmt->execute();
    echo "Updated " . $stmt->rowCount() . " admin users.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>