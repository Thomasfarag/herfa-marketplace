<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Cart.php';
header('Content-Type: application/json');

$cart = new Cart();
$action = $_POST['action'] ?? '';
$productId = (int)($_POST['product_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);

switch ($action) {
    case 'add':
        echo json_encode($cart->add($productId, $quantity));
        break;
    case 'update':
        echo json_encode($cart->updateQuantity($productId, $quantity));
        break;
    case 'remove':
        echo json_encode($cart->remove($productId));
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'عملية مش معروفة']);
}
