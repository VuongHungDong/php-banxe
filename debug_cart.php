<?php
session_start();
require_once __DIR__ . '/core/cart_model.php';

echo "<h1>Debug Cart</h1>";

echo "<h2>Session Content</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>Cart Details (from getCartDetails)</h2>";
$details = getCartDetails();
echo "<pre>";
// Print everything EXCEPT the 'pdo' object if it leaks in somehow, but standard array print is fine
print_r($details);
echo "</pre>";

if (empty($details['items'])) {
    echo "<p style='color:red'>Cart Details Items is EMPTY. This is why checkout redirects back.</p>";
} else {
    echo "<p style='color:green'>Cart Details has items.</p>";
}

echo "<h2>Test Remove</h2>";
if (isset($_GET['remove'])) {
    $id = (int) $_GET['remove'];
    echo "Attempting to remove ID: $id<br>";
    $result = removeFromCart($id);
    echo "Result: " . json_encode($result) . "<br>";
    echo "<a href='debug_cart.php'>Reload</a>";
} else {
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $pid => $item) {
            echo "Item ID: $pid <a href='?remove=$pid'>Try Remove This ID</a><br>";
        }
    } else {
        echo "No items in session to remove.";
    }
}
?>