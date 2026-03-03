<?php
session_start();
if ($_SESSION['role'] != 'admin') header("Location: login.php");
include 'db_config.php';

// Approve Vendor
if (isset($_POST['approve_vendor'])) {
    $vendorId = $_POST['vendor_id'];
    $stmt = $pdo->prepare("UPDATE vendors SET approved = TRUE WHERE id = ?");
    $stmt->execute([$vendorId]);
    // Get email
    $stmt = $pdo->prepare("SELECT u.email FROM users u JOIN vendors v ON u.id = v.user_id WHERE v.id = ?");
    $stmt->execute([$vendorId]);
    sendEmail($stmt->fetchColumn(), "Vendor Approved", "Your store is now live!");
}

// Site Stats Report
$stmt = $pdo->query("SELECT COUNT(*) AS total_users FROM users");
$totalUsers = $stmt->fetchColumn();
$stmt = $pdo->query("SELECT SUM(total) AS total_sales FROM orders WHERE status = 'delivered'");
$totalSales = $stmt->fetchColumn() ?? 0;

// List Pending Vendors
$stmt = $pdo->prepare("SELECT v.id, v.store_name, u.username FROM vendors v JOIN users u ON v.user_id = u.id WHERE v.approved = FALSE");
$stmt->execute();
$pendingVendors = $stmt->fetchAll();
?>
<h1>Admin Dashboard</h1>
<p>Total Users: <?php echo $totalUsers; ?></p>
<p>Total Sales: $<?php echo $totalSales; ?></p>

<h2>Pending Vendor Approvals</h2>
<?php foreach ($pendingVendors as $vendor): ?>
    <div>
        <?php echo $vendor['store_name']; ?> by <?php echo $vendor['username']; ?>
        <form method="POST">
            <input type="hidden" name="vendor_id" value="<?php echo $vendor['id']; ?>">
            <button name="approve_vendor">Approve</button>
        </form>
    </div>
<?php endforeach; ?>

<!-- More: Commission reports, etc. -->