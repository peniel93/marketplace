<?php
session_start();
if ($_SESSION['role'] != 'vendor') header("Location: login.php");
include 'db_config.php';

$stmt = $pdo->prepare("SELECT id FROM vendors WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$vendorId = $stmt->fetchColumn();

// Add Product (existing)

// Update Inventory
if (isset($_POST['update_stock'])) {
    $productId = $_POST['product_id'];
    $newStock = $_POST['stock'];
    $stmt = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ? AND vendor_id = ?");
    $stmt->execute([$newStock, $productId, $vendorId]);
}

// Sales Analytics
$stmt = $pdo->prepare("SELECT SUM(oi.quantity * oi.price) AS total_sales, COUNT(DISTINCT o.id) AS order_count 
                       FROM order_items oi JOIN orders o ON oi.order_id = o.id 
                       WHERE oi.product_id IN (SELECT id FROM products WHERE vendor_id = ?) AND o.status = 'delivered'");
$stmt->execute([$vendorId]);
$analytics = $stmt->fetch();
$totalSales = $analytics['total_sales'] ?? 0;
$orderCount = $analytics['order_count'] ?? 0;

// List Products (existing)
?>
<h1>Vendor Dashboard</h1>
<p>Total Sales: $<?php echo $totalSales; ?></p>
<p>Orders: <?php echo $orderCount; ?></p>

<!-- Add Product Form (existing) -->

<h2>Your Products</h2>
<?php foreach ($products as $product): ?>  <!-- From existing fetch -->
    <div>
        <h3><?php echo $product['name']; ?></h3>
        <p>Stock: <?php echo $product['stock']; ?></p>
        <form method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            New Stock: <input type="number" name="stock" value="<?php echo $product['stock']; ?>">
            <button name="update_stock">Update</button>
        </form>
    </div>
<?php endforeach; ?>