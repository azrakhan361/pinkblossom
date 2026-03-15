<?php include 'frontheader.php'; ?>
<?php 
include 'config.php';
// Get Signature Perfumes category ID
$category_query = mysqli_query($connection, "SELECT category_id FROM categories WHERE category_name = 'signature perfeum'");
$category = mysqli_fetch_assoc($category_query);
$category_id = $category ? $category['category_id'] : 0;

// Sorting logic
$sort = $_GET['sort'] ?? 'default';
$order_by = "p.product_id DESC";
if ($sort == 'price_low') $order_by = "p.product_price ASC";
if ($sort == 'price_high') $order_by = "p.product_price DESC";
if ($sort == 'newest') $order_by = "p.product_id DESC";

// Fetch products for this category
$products = mysqli_query($connection, "SELECT p.* FROM products p WHERE p.category_id = $category_id ORDER BY $order_by");
$product_count = mysqli_num_rows($products);
?>

    <!-- Page Header -->
    <header class="page-header" style="background-image: url('img/frontend/Gemini_Generated_Image_acva8oacva8oacva.png');">
        <div class="header-overlay">
            <h1>Signature Perfumes</h1>
            <p>Timeless elegance in every bottle.</p>
        </div>
    </header>

    <!-- Signature Collection -->
    <section class="section">
        <div class="container">
            <div class="shop-controls">
                <span>Showing all <?php echo $product_count; ?> results</span>
                <select class="sort-select" onchange="location.href='?sort=' + this.value">
                    <option value="default" <?php echo $sort == 'default' ? 'selected' : ''; ?>>Default Sorting</option>
                    <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                </select>
            </div>

            <div class="product-grid">
                <?php foreach($products as $product): ?>
                <!-- Product Card -->
                <?php $isOutOfStock = $product['product_stock'] <= 0; ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="productimages/<?php echo $product['product_image']; ?>" class="main-image" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php if(!empty($product['product_image_2'])): ?>
                            <img src="productimages/<?php echo $product['product_image_2']; ?>" class="hover-image" alt="<?php echo htmlspecialchars($product['product_name']); ?> Hover">
                        <?php endif; ?>
                        <?php if($isOutOfStock): ?>
                            <span class="badge out-of-stock">Out of Stock</span>
                        <?php elseif(!empty($product['sale_price']) && $product['sale_price'] > 0): 
                            $discount_percentage = round((($product['product_price'] - $product['sale_price']) / $product['product_price']) * 100);
                        ?>
                            <span class="badge sale" style="background: #e74a3b; color: #fff; padding: 4px 8px; font-size: 0.85rem; font-weight: bold; position: absolute; top: 0; right: 0; z-index: 2; border-radius: 0;">- <?php echo $discount_percentage; ?> %</span>
                        <?php endif; ?>
                        <button class="wishlist-btn"><i class="far fa-heart"></i></button>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                        <p class="price">
                            <?php if(!empty($product['sale_price']) && $product['sale_price'] > 0): ?>
                                <span class="original-price" style="text-decoration: line-through; color: #858796; font-size: 0.9em;">Rs. <?php echo number_format($product['product_price']); ?></span>
                                <span class="sale-price" style="color: #e74a3b; font-weight: 700; margin-left: 5px;">Rs. <?php echo number_format($product['sale_price']); ?></span>
                            <?php else: ?>
                                Rs. <?php echo number_format($product['product_price']); ?>
                            <?php endif; ?>
                        </p>
                        <div class="product-actions">
                            <?php if($isOutOfStock): ?>
                                <button class="btn btn-outline" disabled style="cursor: not-allowed; opacity: 0.6;">Out of Stock</button>
                            <?php else: ?>
                                <?php $display_price = (!empty($product['sale_price']) && $product['sale_price'] > 0) ? $product['sale_price'] : $product['product_price']; ?>
                                <button class="btn btn-outline add-to-cart-btn" 
                                        data-id="<?php echo $product['product_id']; ?>"
                                        data-name="<?php echo htmlspecialchars($product['product_name']); ?>"
                                        data-price="<?php echo $display_price; ?>"
                                        data-image="productimages/<?php echo $product['product_image']; ?>">
                                    Add to Cart
                                </button>
                            <?php endif; ?>
                            <a href="product_details.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Detail</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="pagination">
                <a href="#" class="active">1</a>
                <a href="#"><i class="fas fa-chevron-right"></i></a>
            </div>
        </div>
    </section>

    <?php include 'includes/frontfooter.php'; ?>

