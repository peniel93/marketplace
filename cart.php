<?php
session_start();
include 'db_config.php';

if (isset($_SESSION['user_id'])) {
    // DB-persisted cart (use a carts table or serialize in users; here, simple order_items temp with order_id NULL or temp flag)
    // For simplicity, use session but sync to DB on add
} else {
    // Session only
}

if (isset($_POST['add_to_cart'])) {
    $productId = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    $_SESSION['cart'][$productId] = ($$_SESSION['cart'][$productId] ?? 0) + $quantity;
}

// Display
$cartItems = [];
$total = 0;
foreach ($_SESSION['cart'] ?? [] as $id => $qty) {
    $stmt = $pdo->prepare("SELECT name, price FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    $subtotal = $item['price'] * $qty;
    $total += $subtotal;
    $cartItems[] = ['name' => $item['name'], 'qty' => $qty, 'subtotal' => $subtotal];
}
?>
<h1>Cart</h1>
<?php foreach ($cartItems as $item): ?>
    <div><?php echo $item['name']; ?> x <?php echo $item['qty']; ?> = $<?php echo $item['subtotal']; ?></div>
<?php endforeach; ?>
<p>Total: $<?php echo $total; ?></p>
<a href="checkout.php">Checkout</a>