<?php
$page_title = "Home Page";
include 'includes/header.php';

// Get featured products
$featured_products = getProducts(null, 8);
$category = isset($_GET['category']) ? $_GET['category'] : null;
if ($category) {
    $products = getProducts($category);
}
?>

<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-white mb-4">
                    Welcome to HoShop
                </h1>
                <p class="lead text-white mb-4">
                    Explore our collection of high quality kitchen appliances,
                     home appliances and bathroom toiletries at affordable prices.
                </p>
                <a href="#products" class="btn btn-warning btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i>Shop Now
                </a>
            </div>
            <div class="col-lg-6">
                <img src="https://flova.vn/uploads/tin-tuc/cac-thiet-bi-nha-bep-cao-cap-can-co-cho-can-bep-hien-dai-cua-ban.jpg" 
                     alt="Kitchen appliances" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <!-- Categories Section -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Product Catalog</h2>
        </div>
        <div class="col-md-4 mb-4">
            <div class="category-card">
                <img src="https://tse3.mm.bing.net/th/id/OIP.HxY9HuTU80oDMSHvDspHEAHaEL?rs=1&pid=ImgDetMain&o=7&rm=3" 
                     alt="Kitchen" class="category-image">
                <div class="category-overlay">
                    <h4>Kitchen equipment</h4>
                    <p>Induction cooker, microwave, blender...</p>
                    <a href="index.php?category=kitchen" class="btn btn-outline-light">See more</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="category-card">
                <img src="https://limosa.vn/wp-content/uploads/2022/07/sua-chua-do-gia-dung-scaled.jpg" 
                     alt="Electronics" class="category-image">
                <div class="category-overlay">
                    <h4>Household electrical appliances</h4>
                    <p>TV, refrigerator, washing machine, air conditioner...</p>
                    <a href="index.php?category=electronics" class="btn btn-outline-light">See more</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="category-card">
                <img src="https://khoinguyen.net.vn/wp-content/uploads/2022/01/bo-thiet-bi-nha-tam-thong-minh-moi-nhat-2022.png" 
                     alt="Bathroom" class="category-image">
                <div class="category-overlay">
                    <h4>Bathroom toiletries</h4>
                    <p>Shower, toilet, sink, mirror...</p>
                    <a href="index.php?category=bathroom" class="btn btn-outline-light">See more</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Section -->
    <section id="products">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="text-center">
                    <?php 
                    if ($category) {
                        switch($category) {
                            case 'kitchen': echo 'Kitchen equipment'; break;
                            case 'electronics': echo 'Household electrical appliances'; break;
                            case 'bathroom': echo 'Bathroom toiletries'; break;
                        }
                    } else {
                        echo 'Featured Products';
                    }
                    ?>
                </h2>
            </div>
        </div>
        <div class="row">
            <?php 
            $products_to_show = $category ? $products : $featured_products;
            if (empty($products_to_show)): 
            ?>
                <!-- Sample products when database is empty -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="product-card">
                        <img src="https://images.pexels.com/photos/4065906/pexels-photo-4065906.jpeg?auto=compress&cs=tinysrgb&w=400" 
                             alt="Blender" class="product-image">
                        <div class="product-info">
                            <h5>Philips blender</h5>
                            <p class="product-price">1,299,000đ</p>
                            <button class="btn btn-primary btn-add-to-cart" data-product-id="1">
                                <i class="fas fa-cart-plus me-2"></i>Add to cart
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="product-card">
                        <img src="https://images.pexels.com/photos/4195504/pexels-photo-4195504.jpeg?auto=compress&cs=tinysrgb&w=400" 
                             alt="Microwave" class="product-image">
                        <div class="product-info">
                            <h5>Samsung Microwave Oven</h5>
                            <p class="product-price">2,499,000đ</p>
                            <button class="btn btn-primary btn-add-to-cart" data-product-id="2">
                                <i class="fas fa-cart-plus me-2"></i>Add to cart
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="product-card">
                        <img src="https://images.pexels.com/photos/4264049/pexels-photo-4264049.jpeg?auto=compress&cs=tinysrgb&w=400" 
                             alt="Refrigerator" class="product-image">
                        <div class="product-info">
                            <h5>LG Inverter Refrigerator</h5>
                            <p class="product-price">15,999,000đ</p>
                            <button class="btn btn-primary btn-add-to-cart" data-product-id="3">
                                <i class="fas fa-cart-plus me-2"></i>Add to cart
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="product-card">
                        <img src="https://images.pexels.com/photos/6585759/pexels-photo-6585759.jpeg?auto=compress&cs=tinysrgb&w=400" 
                             alt="Bathroom set" class="product-image">
                        <div class="product-info">
                            <h5>High-end shower set</h5>
                            <p class="product-price">899,000đ</p>
                            <button class="btn btn-primary btn-add-to-cart" data-product-id="4">
                                <i class="fas fa-cart-plus me-2"></i>Add to cart
                            </button>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($products_to_show as $product): ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="product-card">
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-image">
                        <div class="product-info">
                            <h5><?php echo $product['name']; ?></h5>
                            <p class="product-price"><?php echo number_format($product['price']); ?>đ</p>
                            <button class="btn btn-primary btn-add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                <i class="fas fa-cart-plus me-2"></i>Add to cart
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>