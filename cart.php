<?php
$page_title = "Shopping Cart";
include 'includes/header.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$cart_items = getCartItems($_SESSION['user_id']);
$cart_total = getCartTotal($_SESSION['user_id']);

// Handle cart updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    if (isset($_POST['update_quantity'])) {
        $product_id = $_POST['product_id'];
        $quantity = max(1, intval($_POST['quantity']));
        
        $query = "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $quantity);
        $stmt->bindParam(2, $_SESSION['user_id']);
        $stmt->bindParam(3, $product_id);
        $stmt->execute();
        
        header("Location: cart.php");
        exit();
    }
    
    if (isset($_POST['remove_item'])) {
        $product_id = $_POST['product_id'];
        
        $query = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $_SESSION['user_id']);
        $stmt->bindParam(2, $product_id);
        $stmt->execute();
        
        header("Location: cart.php");
        exit();
    }
    
    if (isset($_POST['checkout'])) {
        if (!empty($cart_items)) {
            $db->beginTransaction();
            
            try {
            // Generate unique order number
            $order_number = 'ORD' . date('Ymd') . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
            
            // Check if order number exists, regenerate if needed
            do {
                $check_query = "SELECT id FROM orders WHERE order_number = ?";
                $check_stmt = $db->prepare($check_query);
                $check_stmt->bindParam(1, $order_number);
                $check_stmt->execute();
                
                if ($check_stmt->rowCount() > 0) {
                    $order_number = 'ORD' . date('Ymd') . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
                }
            } while ($check_stmt->rowCount() > 0);
            
            // Create order
            $query = "INSERT INTO orders (user_id, order_number, total_amount, status, created_at) VALUES (?, ?, ?, 'pending', NOW())";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $_SESSION['user_id']);
            $stmt->bindParam(2, $order_number);
            $stmt->bindParam(3, $cart_total);
            
            if (!$stmt->execute()) {
                throw new Exception('Unable to create order');
            }
            
            $order_id = $db->lastInsertId();
            
            // Add order items
            foreach ($cart_items as $item) {
                $query = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(1, $order_id);
                $stmt->bindParam(2, $item['product_id']);
                $stmt->bindParam(3, $item['quantity']);
                $stmt->bindParam(4, $item['price']);
                
                if (!$stmt->execute()) {
                    throw new Exception('Không thể thêm chi tiết đơn hàng');
                }
            }
            
            // Clear cart
            $query = "DELETE FROM cart WHERE user_id = ?";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $_SESSION['user_id']);
            
            if (!$stmt->execute()) {
                throw new Exception('Unable to delete cart');
            }
            
            $db->commit();
            
            header("Location: profile.php#order-history");
            exit();
            
            } catch (Exception $e) {
                $db->rollback();
                $error = 'An error occurred during payment: ' . $e->getMessage();
            }
        } else {
            $error = 'Cart is empty, cannot checkout!';
        }
    }
}
?>

<div class="container my-5">
    <h2><i class="fas fa-shopping-cart me-2"></i>Your cart</h2>
    
    <?php if (isset($error) && $error): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($success) && $success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
        </div>
    <?php endif; ?>
    
    <?php if (empty($cart_items)): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
            <h4 class="text-muted">Cart is empty</h4>
            <p class="text-muted">You have no products in your shopping cart.</p>
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-shopping-bag me-2"></i>Continue shopping
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Products in cart</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item p-3 border-bottom">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" 
                                         class="img-fluid rounded">
                                </div>
                                <div class="col-md-4">
                                    <h6><?php echo $item['name']; ?></h6>
                                    <p class="text-muted small mb-0">Unit price: <?php echo number_format($item['price']); ?>đ</p>
                                </div>
                                <div class="col-md-3">
                                    <form method="POST" class="d-flex align-items-center">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                               min="1" class="form-control form-control-sm me-2" style="width: 80px;">
                                        <button type="submit" name="update_quantity" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-2">
                                    <strong><?php echo number_format($item['price'] * $item['quantity']); ?>đ</strong>
                                </div>
                                <div class="col-md-1">
                                    <form method="POST">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                        <button type="submit" name="remove_item" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Are you sure you want to delete this product?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Provisional:</span>
                            <span><?php echo number_format($cart_total); ?>đ</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Shipping fee:</span>
                            <span class="text-success">Free of charge</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total:</strong>
                            <strong class="text-primary"><?php echo number_format($cart_total); ?>đ</strong>
                        </div>
                        
                        <form method="POST">
                            <?php if (!empty($cart_items)): ?>
                            <button type="submit" name="checkout" class="btn btn-success btn-lg w-100" >
                                <i class="fas fa-credit-card me-2" ></i>Pay
                            </button>
                            <?php else: ?>
                            <button type="button" class="btn btn-secondary btn-lg w-100" disabled>
                                <i class="fas fa-credit-card me-2"></i>Cart is empty
                            </button>
                            <?php endif; ?>
                        </form>
                        
                        <a href="index.php" class="btn btn-outline-primary w-100 mt-2">
                            <i class="fas fa-arrow-left me-2"></i>Continue shopping
                        </a>
                    </div>
                </div>
                
                <!-- Coupon Code -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h6>Discount code</h6>
                    </div>
                    <div class="card-body">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Enter coupon code">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="fas fa-check"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>