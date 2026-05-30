<?php 
include "connection.php"; 
function getProducts(){ 

    global $conn; 
    $query = "SELECT * FROM products"; 
    $stmt = $conn->prepare($query); 
    $stmt->execute(); 
    return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    } 
    
function addProduct($name, $description, $price){ 
    
    global $conn; 
    $query = "INSERT INTO products(name, description, price) 
    VALUES (?, ?, ?)"; 
    $stmt = $conn->prepare($query); 
    return $stmt->execute([$name, $description, $price]); 
    
    } 
function updateProduct($id, $name, $description, $price){ 
    
    global $conn; 
    $query = "UPDATE products 
    SET name=?, description=?, price=? 
    WHERE id=?"; 
    $stmt = $conn->prepare($query); 
    return $stmt->execute([$name, $description, $price, $id]); 
    
    } 
function deleteProduct($id){ 
    global $conn; 
    $query = "DELETE FROM products WHERE id=?"; 
    $stmt = $conn->prepare($query); 
    return $stmt->execute([$id]); 
    } 
?>