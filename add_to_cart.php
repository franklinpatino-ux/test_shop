<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $productId = $_POST['id'];

    $query = "INSERT INTO cart_items (product_id, quantity, user_id, created)
              VALUES (?, 1, 1, NOW())";

    $stmt = $conn->prepare($query);
    $stmt->execute([$productId]);

    echo "Producto añadido a la cesta";
}
?>