<?php
session_start();
include 'db_config.php';

$search = isset($_GET['search']) ? "%" . sanitizeInput($_GET['search']) . "%" : '%';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$whereCategory = $category ? "AND p.category_id = :category" : "";
$stmt = $pdo->prepare("SELECT p.*, v.store_name FROM products p 
                       JOIN vendors v ON p.vendor_id = v.id 
                       WHERE p.name LIKE :search $whereCategory AND p.status = 'active' 
                       LIMIT :limit OFFSET :offset");
$stmt->bindParam(':search', $search);
if ($category) $stmt->bindParam(':category', $category, PDO::PARAM_INT);
$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

// Total for pagination
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p WHERE p.name LIKE :search $whereCategory AND p.status = 'active'");
$countStmt->bindParam(':search', $search);
if ($category) $countStmt->bindParam(':category', $category, PDO::PARAM_INT);
$countStmt->execute();
$total = $countStmt->fetchColumn();
$pages = ceil($total / $limit);
?>
<h1>Products</h1>
<form method="GET">
    Search: <input type="text" name="search">
    Category: <select name="category">
        <option value="0">All</option>
        <!-- Populate categories from DB -->
        <?php $cats = $pdo->query("SELECT * FROM categories")->fetchAll(); ?>
        <?php foreach ($cats as $cat): ?>
            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
        <?php endforeach; ?>
    </select>
    <button>Filter</button>
</form>
<?php foreach ($products as $product): ?>
    <div>
        <h2><?php echo $product['name']; ?></h2>
        <p>Price: $<?php echo $product['price']; ?></p>
        <a href="product_details.php?id=<?php echo $product['id']; ?>">View</a>
    </div>
<?php endforeach; ?>
<!-- Pagination -->
<?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?php echo $i; ?>&search=<?php echo $_GET['search'] ?? ''; ?>&category=<?php echo $category; ?>"><?php echo $i; ?></a>
<?php endfor; ?>