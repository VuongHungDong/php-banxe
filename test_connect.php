<?php
require_once __DIR__ . '/db/pdo.php';

try {
    echo "<h1>Database Connection Test</h1>";
    echo "Connection status: <strong>Connected Successfully</strong><br>";

    $stmt = $pdo->query("SELECT * FROM users");
    $users = $stmt->fetchAll();

    echo "<h2>Users Table Content (" . count($users) . " records)</h2>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Email</th><th>Password</th><th>Role</th></tr>";
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>" . (isset($user['id']) ? $user['id'] : 'N/A') . "</td>";
        echo "<td>" . (isset($user['email']) ? $user['email'] : 'N/A') . "</td>";
        echo "<td>" . (isset($user['password']) ? $user['password'] : 'N/A') . "</td>";
        echo "<td>" . (isset($user['role']) ? $user['role'] : 'N/A') . "</td>";
        echo "</tr>";
    }
    echo "</table>";

} catch (Exception $e) {
    echo "<h1>Connection Failed</h1>";
    echo "Error message: " . $e->getMessage();
}
