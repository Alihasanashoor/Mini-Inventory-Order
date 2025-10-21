<?php
# Start a new session
session_start();
# Prevent browser caching to ensure the latest data
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
# Additional header for older browsers to disable caching
header('Pragma: no-cache');
# Set the page title 
$pageTitle="Add products";
# Get the full filesystem path to the CSS file
$cssFs = __DIR__ . '/../public/CSS/Style.css';
# Define the public URL path to the same CSS file
$cssUrl = '/mini-Inventory-Order/public/CSS/Style.css'; 
# Add version tag to force CSS reload if the file was updated
$styleSheet = $cssUrl . '?v=' . (is_file($cssFs) ? filemtime($cssFs) : time());

#Load required files
require_once __DIR__ . '/../models/InventoryModel.php'; #model
require_once __DIR__ . '/../controllers/InventoryController.php'; #controller

# Create model and controller objects to access their methods
$model = new InventoryModel();
$controller = new InventoryController($model);

#handel POST
if(($_SERVER['REQUEST_METHOD'] ?? '') == 'POST'){
    # Get selected product ID safely
    $productId= (int)$_POST['product_id'] ? (int)$_POST['product_id']: 0;
    # If valid ID, add product to order and store result in session
    if($productId > 0){
    $result= $controller->addToOrder($productId, 1);
    $_SESSION['flash'] = $result;
    }
    # Refresh page to prevent form resubmission
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

#GET PRODUCTS AFTER POSSIBLE UPDATE
$products = $model->getAllProducts();
#load header
require_once __DIR__.'/../view/partials/header.php';

# Display flash message
if (!empty($_SESSION['flash'])) {
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']); 

    // Simple style, for the message
    echo '<div style="
        margin:10px 0;
        padding:10px;
        border-radius:5px;
        color:' . ($f['type'] === 'success' ? 'green' : 'red') . ';
        border:1px solid ' . ($f['type'] === 'success' ? 'green' : 'red') . ';
        font-weight:bold;
    ">' . htmlspecialchars($f['message']) . '</div>';
}
#load table
require_once __DIR__.'/../view/tables/products_table.php';


?> 

