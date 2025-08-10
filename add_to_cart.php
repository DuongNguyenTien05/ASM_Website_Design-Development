<?php
require_once 'includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to add products to cart!']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product!']);
        exit();
    }
    
    // Check if product exists
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT id, name, price FROM products WHERE id = ? AND status = 'active'";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $product_id);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        echo json_encode(['success' => false, 'message' => 'Product does not exist!']);
        exit();
    }
    
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Check if item already exists in cart
    $query = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $_SESSION['user_id']);
    $stmt->bindParam(2, $product_id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        // Update quantity
        $query = "UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $quantity);
        $stmt->bindParam(2, $_SESSION['user_id']);
        $stmt->bindParam(3, $product_id);
    } else {
        // Insert new item
        $query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $_SESSION['user_id']);
        $stmt->bindParam(2, $product_id);
        $stmt->bindParam(3, $quantity);
    }
    
    if ($stmt->execute()) {
        // Get cart count
        $cart_count = getCartItemCount($_SESSION['user_id']);
        echo json_encode([
            'success' => true, 
            'message' => 'Product added to cart successfully!',
            'cart_count' => $cart_count
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding product to cart!']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method!']);
}
?>