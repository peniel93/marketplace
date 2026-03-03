<?php
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];  // customer or vendor
    
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $password, $role]);
    $userId = $pdo->lastInsertId();
    
    if ($role == 'vendor') {
        $storeName = sanitizeInput($_POST['store_name']);
        $stmt = $pdo->prepare("INSERT INTO vendors (user_id, store_name) VALUES (?, ?)");
        $stmt->execute([$userId, $storeName]);
        sendEmail($email, "Vendor Registration", "Your vendor account is pending approval.");
    }
    echo "Registered! " . ($role == 'vendor' ? "Awaiting approval." : "");
}
?>
<form method="POST">
    Username: <input type="text" name="username" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    Role: <select name="role"><option value="customer">Customer</option><option value="vendor">Vendor</option></select><br>
    Store Name (if vendor): <input type="text" name="store_name"><br>
    <button type="submit">Register</button>
</form>