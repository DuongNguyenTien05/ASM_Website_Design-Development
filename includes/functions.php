<?php
session_start();
require_once 'config/database.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserInfo($user_id) {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $user_id);
    $stmt->execute();
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getProducts($category = null, $limit = null) {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM products WHERE status = 'active'";
    if ($category) {
        $query .= " AND category = :category";
    }
    $query .= " ORDER BY created_at DESC";
    if ($limit) {
        $query .= " LIMIT :limit";
    }
    
    $stmt = $db->prepare($query);
    if ($category) {
        $stmt->bindParam(':category', $category);
    }
    if ($limit) {
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    }
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCartItems($user_id) {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT c.*, p.name, p.price, p.image 
              FROM cart c 
              JOIN products p ON c.product_id = p.id 
              WHERE c.user_id = ? AND p.status = 'active'
              ORDER BY c.created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $user_id);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCartTotal($user_id) {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT SUM(c.quantity * p.price) as total 
              FROM cart c 
              JOIN products p ON c.product_id = p.id 
              WHERE c.user_id = ? AND p.status = 'active'";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $user_id);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total'] ?? 0;
}

function addToCart($user_id, $product_id, $quantity = 1) {
    $database = new Database();
    $db = $database->getConnection();
    
    // Check if item already exists in cart
    $query = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $user_id);
    $stmt->bindParam(2, $product_id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        // Update quantity
        $query = "UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $quantity);
        $stmt->bindParam(2, $user_id);
        $stmt->bindParam(3, $product_id);
    } else {
        // Insert new item
        $query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $user_id);
        $stmt->bindParam(2, $product_id);
        $stmt->bindParam(3, $quantity);
    }
    
    return $stmt->execute();
}

function getCartItemCount($user_id) {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $user_id);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total'] ?? 0;
}
?>