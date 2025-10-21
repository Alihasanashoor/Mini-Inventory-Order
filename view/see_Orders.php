<?php
# Start a new session
session_start();
# Set the page title 
$pageTitle="See Orders";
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

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['delete_order'])) {
    $orderId = $_POST['ID'] ?? 0;        // safe cast; only runs if ID exists
    $result  = $controller->DeleteOrder($orderId);  // correct method name
    

    header('Location: ' . $_SERVER['PHP_SELF']);     // clean PRG redirect
    exit;
}
#Get all orders
$Orders = $model->getAllOrders();
#load header
require_once __DIR__.'/../view/partials/header.php';

#load table
require_once __DIR__.'/../view/tables/Orders_table.php';
?>