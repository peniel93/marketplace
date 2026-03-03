<?php
header('Content-Type: application/json');
include 'db_config.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = explode('/', trim($_SERVER['PATH_INFO'], '/'));

if ($method == 'GET' && $path[0] == 'products') {
    $stmt = $pdo->query("SELECT * FROM products");
    echo json_encode($stmt->fetchAll());
} elseif ($method == 'POST' && $path[0] == 'products') {
    // Auth check, then insert (for demo)
    $data = json_decode(file_get_contents('php://input'), true);
    // Insert logic...
    echo json_encode(['status' => 'success']);
}
// Add more endpoints: /orders, etc.
?>