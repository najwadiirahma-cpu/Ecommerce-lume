<?php
require_once "../../database/config.php";

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Product ID required']);
    exit;
}

$id = (int)$_GET['id'];
$query = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $product = $result->fetch_assoc();
    
    // Parse sizes
    $sizesArray = [];
    if (!empty($product['sizes'])) {
        $sizesArray = array_map('trim', explode(',', $product['sizes']));
    } else {
        // Fallback defaults if no specific sizes set
        if ($product['category'] === 'ring') {
            for ($i = 8; $i <= 24; $i++) $sizesArray[] = (string)$i;
        } elseif ($product['category'] === 'necklace') {
            $sizesArray = ["40cm", "45cm", "50cm", "55cm", "60cm"];
        }
    }

    echo json_encode([
        'success' => true,
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => $product['image'],
        'stock' => $product['stock'],
        'category' => $product['category'],
        'sizes' => $sizesArray
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
}
