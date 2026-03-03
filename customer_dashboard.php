<?php
session_start();
if ($_SESSION['role'] != 'customer') header("Location: login.php");
include 'db_config.php';

// Order History
$stmt = $pdo->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

// Wishlist
if (isset($_POST['add_wishlist'])) {
    $productId = $_POST['product_id'];
    $stmt = $pdo->prepare("INSERT IGNORE INTO wishlists (customer_id, product_id) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $productId]);
}

$stmt = $pdo->prepare("SELECT p.* FROM products p JOIN wishlists w ON p.id = w.product_id WHERE w.customer_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$wishlist = $stmt->fetchAll();
?>
<h1>Customer Dashboard</h1>
<h2>Order History</h2>
<?php foreach ($orders as $order): ?>
    <div>
        Order #<?php echo $order['id']; ?> - Status: <?php echo $order['status']; ?> - Total: $<?php echo $order['total']; ?>
    </div>
<?php endforeach; ?>

<h2>Wishlist</h2>
<?php foreach ($wishlist as $item): ?>
    <div><?php echo $item['name']; ?></div>
<?php endforeach; ?>