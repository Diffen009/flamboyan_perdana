<?php
require_once 'db_config.php';

function getAllProducts() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = $conn->query($sql);
    
    $products = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[$row['id']] = [
                'name' => $row['name'],
                'description' => $row['description'],
                'price' => $row['price'],
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at']
            ];
        }
    }
    
    return $products;
}

function addProduct($name, $description, $price) {
    if (empty($name) || empty($description) || empty($price)) {
        return false;
    }
    
    $conn = getDBConnection();
    
    $name = $conn->real_escape_string($name);
    $description = $conn->real_escape_string($description);
    $price = floatval($price);
    
    $sql = "INSERT INTO products (name, description, price) VALUES ('$name', '$description', $price)";
    
    if ($conn->query($sql)) {
        return true;
    }
    
    return false;
}

function deleteProduct($id) {
    $conn = getDBConnection();
    $id = intval($id);
    
    $sql = "DELETE FROM products WHERE id = $id";
    
    if ($conn->query($sql)) {
        return true;
    }
    
    return false;
}

function updateProduct($id, $name, $description, $price) {
    $conn = getDBConnection();
    
    $id = intval($id);
    $name = $conn->real_escape_string($name);
    $description = $conn->real_escape_string($description);
    $price = floatval($price);
    
    $sql = "UPDATE products SET name = '$name', description = '$description', price = $price WHERE id = $id";
    
    if ($conn->query($sql)) {
        return true;
    }
    
    return false;
}

function getProductById($id) {
    $conn = getDBConnection();
    $id = intval($id);
    
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

function formatPrice($price) {
    return CURRENCY . ' ' . number_format($price, 0, ',', '.');
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>