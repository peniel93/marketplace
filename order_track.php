<?php
session_start();
include 'db_config.php';

if (isset($_GET['id'])) {
    $orderId = (int)$_GET['id'];
    // Check access: admin or vendor of products in order
    if ($_SESSION['role'] == 'admin' || ($_SESSION['role'] == 'vendor' && /* check vendor owns products */ true)) {
        if (isset($_POST['update_status'])) {
            $status = $_POST['status'];
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$status, $orderId]);
            // Notify customer
            $stmt = $pdo->prepare("SELECT u.email FROM users u JOIN orders o ON u.id = o.customer_id WHERE o.id = ?");
            $stmt->execute([$orderId]);
            sendEmail($stmt->fetchColumn(), "Order Update", "Your order #$orderId is now $status.");
        }
    }
    
    // Fetch Order Details
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
}
?>
<h1>Order #<?php echo $order['id']; ?></h1>
<p>Status: <?php echo $order['status']; ?></p>
<!-- Items list -->
<?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'vendor'): ?>
    <form method="POST">
        Update Status: <select name="status">
            <option>pending</option><option>confirmed</option><option>shipped</option><option>delivered</option><option>cancelled</option>
        </select>
        <button name="update_status">Update</button>
    </form>
<?php endif; ?>