<?php
$page_title = "Contact";
include 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'Please fill in all required information!';
    } else {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "INSERT INTO contacts (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $name);
        $stmt->bindParam(2, $email);
        $stmt->bindParam(3, $phone);
        $stmt->bindParam(4, $subject);
        $stmt->bindParam(5, $message);
        
        if ($stmt->execute()) {
            $success = 'Contact sent successfully! We will reply to you as soon as possible.';
        } else {
            $error = 'An error occurred while sending the contact. Please try again!';
        }
    }
}
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h2><i class="fas fa-phone me-2"></i>Contact us</h2>
            <p class="lead text-muted">We are always ready to support you 24/7</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-envelope me-2"></i>Send us a message</h5>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">
                                        <i class="fas fa-user me-2"></i>Full name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope me-2"></i>Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">
                                        <i class="fas fa-phone me-2"></i>Phone number
                                    </label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="subject" class="form-label">
                                        <i class="fas fa-tag me-2"></i>Topic <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="subject" name="subject" required>
                                        <option value="">Select a topic</option>
                                        <option value="Technical Support" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Technical Support') ? 'selected' : ''; ?>>Technical Support</option>
                                        <option value="Order" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Order') ? 'selected' : ''; ?>>Order</option>
                                        <option value="Guarantee" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Guarantee') ? 'selected' : ''; ?>>Guarantee</option>
                                        <option value="Returns" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Returns') ? 'selected' : ''; ?>>Returns</option>
                                        <option value="Other" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">
                                <i class="fas fa-comment me-2"></i>Content <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="message" name="message" rows="5" 
                                      placeholder="Enter your message..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Send message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header bg-success text-white">
                    <h5><i class="fas fa-info-circle me-2"></i>Contact information</h5>
                </div>
                <div class="card-body">
                    <div class="contact-info">
                        <div class="mb-3">
                            <h6><i class="fas fa-map-marker-alt text-danger me-2"></i>Address</h6>
                            <p class="text-muted">56 Lap Tri village, Kim Anh commune, Hanoi city</p>
                        </div>
                        
                        <div class="mb-3">
                            <h6><i class="fas fa-phone text-success me-2"></i>Phone</h6>
                            <p class="text-muted">
                                <a href="tel:+84123456789" class="text-decoration-none">0123 456 789</a><br>
                                <a href="tel:+84987654321" class="text-decoration-none">0987 086 412<</a>
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <h6><i class="fas fa-envelope text-primary me-2"></i>Email</h6>
                            <p class="text-muted">
                                <a href="mailto:info@hoshop.com" class="text-decoration-none">info@hoshop.com</a><br>
                                <a href="mailto:support@hoshop.com" class="text-decoration-none">support@hoshop.com</a>
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <h6><i class="fas fa-clock text-warning me-2"></i>Working hours</h6>
                            <p class="text-muted">
                                Monday - Friday: 8:00 - 22:00<br>
                                Saturday - Sunday: 9:00 - 21:00
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h5><i class="fab fa-facebook me-2"></i>Connect with us</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-around">
                        <a href="#" class="btn btn-outline-primary btn-lg">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-outline-info btn-lg">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-danger btn-lg">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="btn btn-outline-success btn-lg">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                    <p class="text-center mt-3 text-muted small">
                        Follow us to stay updated with the latest products!
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>