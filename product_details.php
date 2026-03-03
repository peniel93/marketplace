<?php
session_start();
include 'db_config.php';
$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT p.*, v.store_name FROM products p JOIN vendors v ON p.vendor_id = v.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

// Reviews
if (isset($_POST['add_review']) && $_SESSION['role'] == 'customer') {
    $rating = (int)$_POST['rating'];
    $comment = sanitizeInput($_POST['comment']);
    $stmt = $pdo->prepare("INSERT INTO reviews (product_id, customer_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id, $_SESSION['user_id'], $rating, $comment]);
}

// Fetch Reviews
$stmt = $pdo->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.customer_id = u.id WHERE r.product_id = ?");
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();
?>
<h1><?php echo $product['name']; ?></h1>
<p>Price: $<?php echo $product['price']; ?></p>
<p>Average Rating: <?php echo $product['average_rating'] ?? 'N/A'; ?></p>
<img src="<?php echo $product['image']; ?>" alt="Product Image">

<form method="POST" action="cart.php">  <!-- Add to Cart -->
    Quantity: <input type="number" name="quantity" value="1">
    <input type="hidden" name="product_id" value="<?php echo $id; ?>">
    <button name="add_to_cart">Add to Cart</button>
</form>

<form method="POST" action="customer_dashboard.php">  <!-- Add to Wishlist -->
    <input type="hidden" name="product_id" value="<?php echo $id; ?>">
    <button name="add_wishlist">Add to Wishlist</button>
</form>

<h2>Reviews</h2>
<?php foreach ($reviews as $review): ?>
    <div>
        <?php echo $review['username']; ?>: <?php echo $review['rating']; ?>/5 - <?php echo $review['comment']; ?>
    </div>
<?php endforeach; ?>

<?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'customer'): ?>
    <form method="POST">
        Rating: <select name="rating"><option>1</option><option>2</option><option>3</option><option>4</option><option>5</option></select><br>
        Comment: <textarea name="comment"></textarea><br>
        <button name="add_review">Submit Review</button>
    </form>
<?php endif; ?>