<?php include 'frontheader.php'; ?>
<?php 
include 'config.php';
$search = isset($_GET['q']) ? mysqli_real_escape_string($connection, $_GET['q']) : '';

$query = "SELECT * FROM products WHERE product_name LIKE '%$search%' OR product_description LIKE '%$search%'";
$products = mysqli_query($connection, $query);
$product_count = mysqli_num_rows($products);
?>

    <header class="page-header">
        <div class="header-overlay">
            <h1>Search Results</h1>
            <p><?php echo $product_count; ?> products found for "<?php echo htmlspecialchars($search); ?>"</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="product-grid">
                <?php if($product_count > 0): ?>
                    <?php foreach($products as $product): ?>
                    <?php $isOutOfStock = $product['product_stock'] <= 0; ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="productimages/<?php echo $product['product_image']; ?>" class="main-image" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                            <?php if(!empty($product['product_image_2'])): ?>
                                <img src="productimages/<?php echo $product['product_image_2']; ?>" class="hover-image" alt="<?php echo htmlspecialchars($product['product_name']); ?> Hover">
                            <?php endif; ?>
                            <?php if($isOutOfStock): ?><span class="badge out-of-stock">Out of Stock</span><?php endif; ?>
                            <button class="wishlist-btn"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                            <p class="price">Rs. <?php echo number_format($product['product_price']); ?></p>
                            <div class="product-actions">
                                <?php if(!$isOutOfStock): ?>
                                    <button class="btn btn-outline add-to-cart-btn" 
                                            data-id="<?php echo $product['product_id']; ?>"
                                            data-name="<?php echo htmlspecialchars($product['product_name']); ?>"
                                            data-price="<?php echo $product['product_price']; ?>"
                                            data-image="productimages/<?php echo $product['product_image']; ?>">
                                        Add to Cart
                                    </button>
                                <?php endif; ?>
                                <a href="product_details.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align: center; width: 100%; padding: 50px;">
                        <h3>No products found for "<?php echo htmlspecialchars($search); ?>"</h3>
                        <a href="index.php" class="btn btn-primary" style="margin-top: 20px;">Return to Shop</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php include 'includes/frontfooter.php'; ?>
