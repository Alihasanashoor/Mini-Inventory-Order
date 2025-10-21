<?php
# Start a new session
session_start();
# Set the page title 
$pageTitle = "Home";
# Get the full filesystem path to the CSS file
$cssFs     = __DIR__ . '/public/CSS/Style.css';
# Define the public URL path to the same CSS file
$cssUrl    = '/mini-Inventory-Order/public/CSS/Style.css';
# Add version tag to force CSS reload if the file was updated
$styleSheet = $cssUrl . '?v=' . (is_file($cssFs) ? filemtime($cssFs) : time());
#load header
require_once __DIR__ . '/view/partials/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= $styleSheet ?>">
</head>
<body>
  <main class="home-page">
    <h1>Welcome to Mini Inventory & Order System</h1>
  <!--buttons to go to pages-->
    <div class="button-container">
      <a class="btn-home" href="/mini-Inventory-Order/view/AddProducts.php">See Available Products</a>
    </div>

    <div class="button-container">
      <a class="btn-home" href="/mini-Inventory-Order/view/see_orders.php">See Orders</a>
    </div>
  </main>
</body>
</html>
