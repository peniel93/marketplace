<?php
// index.php - Simple welcome page
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multi-Vendor Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container text-center mt-5 pt-5">
        <h1 class="display-4 mb-4">Welcome to the Marketplace</h1>
        <p class="lead mb-5">A multi-vendor online store built with PHP & MySQL</p>

        <div class="row justify-content-center g-4">
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">For Customers</h5>
                        <p class="card-text">Browse products, add to cart, place orders</p>
                        <a href="login.php" class="btn btn-primary mt-auto">Login</a>
                        <a href="register.php" class="btn btn-outline-primary mt-2">Register</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">For Vendors</h5>
                        <p class="card-text">Manage your store, add products, view sales</p>
                        <a href="login.php" class="btn btn-primary mt-auto">Vendor Login</a>
                        <small class="text-muted mt-2">(Register as vendor and await approval)</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Admin Area</h5>
                        <p class="card-text">Approve vendors, view reports, manage site</p>
                        <a href="login.php" class="btn btn-primary mt-auto">Admin Login</a>
                    </div>
                </div>
            </div>
        </div>

        <p class="mt-5 text-muted">
            <small>Built for learning PHP + MySQL • Running on XAMPP</small>
        </p>
    </div>
</body>
</html>