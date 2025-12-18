<?php
require_once "database/config.php";

function executeQuery($conn, $sql, $message) {
    if ($conn->query($sql) === TRUE) {
        echo "[SUCCESS] $message\n";
    } else {
        // Ignore "Duplicate column name" error
        if ($conn->errno == 1060) {
            echo "[INFO] $message (Column already exists)\n";
        } else {
            echo "[ERROR] $message: " . $conn->error . "\n";
        }
    }
}

// 1. Add 'sizes' to products table
executeQuery($conn, "ALTER TABLE products ADD COLUMN sizes VARCHAR(255) AFTER description", "Added 'sizes' to 'products'");

// 2. Add 'size' to cart table
executeQuery($conn, "ALTER TABLE cart ADD COLUMN size VARCHAR(50) AFTER quantity", "Added 'size' to 'cart'");

// 3. Add 'size' to order_items table
executeQuery($conn, "ALTER TABLE order_items ADD COLUMN size VARCHAR(50) AFTER quantity", "Added 'size' to 'order_items'");

echo "Database update completed.";
?>
