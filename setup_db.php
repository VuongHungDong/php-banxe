<?php
require_once __DIR__ . '/db/config.php';

try {
    // Connect without DB name first to create it if needed
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read SQL file
    $sql = file_get_contents(__DIR__ . '/db/database.sql');

    // Execute SQL
    $pdo->exec($sql);

    echo "<h1>Database Setup Successful</h1>";
    echo "<p>Tables created successfully.</p>";
    echo "<a href='index.php'>Go to Home</a>";

} catch (PDOException $e) {
    echo "<h1>Error</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
