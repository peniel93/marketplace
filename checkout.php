<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer' || empty($_SESSION['cart'])) header("Location: login.php");
include 'db_config.php';

// Get Addresses
$stmt = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$addresses = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $addressId = $_POST['address_id'];
    $paymentMethod = $_POST['payment_method'];
    
    // Calculate total
    $total = 0;
    foreach ($_SESSION['cart'] as $id => $qty) {
        $price = $pdo->query("SELECT price FROM products WHERE id = $id")->fetchColumn();
        $total += $price * $qty;
    }
    
    // Transaction for order
    $pdo->beginTransaction();
    try {
        // Insert Order (add address_id if extending schema)
        $stmt = $pdo->prepare("INSERT INTO orders (customer_id, total) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $total]);
        $orderId = $pdo->lastInsertId();
        
        // Insert Items & Update Stock
        foreach ($_SESSION['cart'] as $id => $qty) {
            $price = $pdo->query("SELECT price FROM products WHERE id = $id")->fetchColumn();
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$orderId, $id, $qty, $price]);
            $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")->execute([$qty, $id]);
        }
        
        // Simulate Payment
        $transactionId = 'SIM-' . rand(1000, 9999);
        $stmt = $pdo->prepare("INSERT INTO payments (order_id, amount, method, status, transaction_id) VALUES (?, ?, ?, 'completed', ?)");
        $stmt->execute([$orderId, $total, $paymentMethod, $transactionId]);
        
        $pdo->commit();
        unset($_SESSION['cart']);
        sendEmail($pdo->query("SELECT email FROM users WHERE id = {$_SESSION['user_id']}")->fetchColumn(), "Order Confirmation", "Order #$orderId placed successfully.");
        echo "Order placed! Transaction: $transactionId";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>
<h1>Checkout</h1>
<form method="POST">
    Select Address: <select name="address_id">
        <?php foreach ($addresses as $addr): ?>
            <option value="<?php echo $addr['id']; ?>"><?php echo $addr['street'] . ', ' . $addr['city']; ?></option>
        <?php endforeach; ?>
    </select><br>
    <!-- Add new address form if needed -->
    Payment Method: <select name="payment_method">
        <option>paypal</option><option>credit_card</option><option>cash_on_delivery</option>
    </select><br>
    <button type="submit">Place Order</button>
</form>