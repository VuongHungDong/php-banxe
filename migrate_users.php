<?php
require_once 'd:/xampp/htdocs/phpbailam/db/pdo.php';

try {
    $pdo->beginTransaction();

    // Add fullname
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN fullname varchar(100) NOT NULL AFTER id");
        echo "Added fullname.\n";
    } catch (PDOException $e) {
        echo "fullname might exist or error: " . $e->getMessage() . "\n";
    }

    // Add phone
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN phone varchar(20) DEFAULT NULL AFTER password");
        echo "Added phone.\n";
    } catch (PDOException $e) {
        echo "phone might exist or error: " . $e->getMessage() . "\n";
    }

    // Add address
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN address text DEFAULT NULL AFTER phone");
        echo "Added address.\n";
    } catch (PDOException $e) {
        echo "address might exist or error: " . $e->getMessage() . "\n";
    }

    // Add role if not exists (it exists, but maybe check enum?) - skipping as it exists

    // Add status
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN status enum('active','banned') NOT NULL DEFAULT 'active' AFTER role");
        echo "Added status.\n";
    } catch (PDOException $e) {
        echo "status might exist or error: " . $e->getMessage() . "\n";
    }

    // Add created_at
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN created_at datetime DEFAULT CURRENT_TIMESTAMP");
        echo "Added created_at.\n";
    } catch (PDOException $e) {
        echo "created_at might exist or error: " . $e->getMessage() . "\n";
    }

    // Add updated_at
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN updated_at datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP");
        echo "Added updated_at.\n";
    } catch (PDOException $e) {
        echo "updated_at might exist or error: " . $e->getMessage() . "\n";
    }

    $pdo->commit();
    echo "Migration completed successfully.";
} catch (PDOException $e) {
    $pdo->rollBack();
    echo "Fatal Error: " . $e->getMessage();
}
?>