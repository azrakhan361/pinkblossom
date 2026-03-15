<?php 
include 'config.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle Review Submission
if (isset($_POST['submit_review'])) {
    $reviewer = mysqli_real_escape_string($connection, $_POST['reviewer_name'] ?? 'Anonymous');
    $rating = intval($_POST['rating'] ?? 5);
    $comment = mysqli_real_escape_string($connection, $_POST['comment'] ?? '');
    
    $review_sql = "INSERT INTO reviews (product_id, user_name, rating, comment) VALUES ($product_id, '$reviewer', $rating, '$comment')";
    mysqli_query($connection, $review_sql);
    header("Location: product_details.php?id=$product_id#reviews");
    exit;
}

include 'frontheader.php'; 

// Fetch product details
$query = "SELECT p.*, c.category_name, b.brand_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          LEFT JOIN brands b ON p.brand_id = b.brand_id 
          WHERE p.product_id = $product_id";
$result = mysqli_query($connection, $query);
$product = mysqli_fetch_assoc($result);

if(!$product) {
    echo "<script>alert('Product not found!'); window.location.href='index.php';</script>";
    exit;
}

// Collect all available images
$images = [];
if($product['product_image']) $images[] = 'productimages/' . $product['product_image'];
if($product['product_image_2']) $images[] = 'productimages/' . $product['product_image_2'];
if($product['product_image_3']) $images[] = 'productimages/' . $product['product_image_3'];
if($product['product_image_4']) $images[] = 'productimages/' . $product['product_image_4'];


// Fetch Reviews
$reviews_query = "SELECT * FROM reviews WHERE product_id = $product_id ORDER BY created_at DESC";
$reviews_result = mysqli_query($connection, $reviews_query);

if (!$reviews_result) {
    // If the table is missing or query fails, set count to 0 and result to null
    $review_count = 0;
    $reviews_result = false;
} else {
    $review_count = mysqli_num_rows($reviews_result);
}
?>

    <!-- Product Details Section -->
    <section class="section product-details-section">
        <div class="container product-details-container">
            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="main-image">
                    <img src="<?php echo $images[0]; ?>" id="mainImg" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                </div>
                <div class="thumbnail-list">
                    <?php foreach($images as $index => $image): ?>
                    <div class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" onclick="changeImage('<?php echo $image; ?>', this)">
                        <img src="<?php echo $image; ?>" alt="View <?php echo $index + 1; ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info-details">
                <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
                <h1 class="product-title"><?php echo htmlspecialchars($product['product_name']); ?></h1>
                <div class="product-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                    <span>(24 Reviews)</span>
                </div>
                <?php if(!empty($product['sale_price']) && $product['sale_price'] > 0): 
                    $discount_percentage = round((($product['product_price'] - $product['sale_price']) / $product['product_price']) * 100);
                ?>
                    <span class="badge sale" style="background: #e74a3b; color: #fff; padding: 4px 8px; font-size: 0.85rem; font-weight: bold; display: inline-block; margin-bottom: 15px; border-radius: 0;">- <?php echo $discount_percentage; ?> %</span>
                    <p class="product-price" style="display: flex; align-items: center; gap: 10px;">
                        <span id="original-price" data-base-original="<?php echo $product['product_price']; ?>" style="text-decoration: line-through; color: #858796; font-size: 0.8em;">Rs. <?php echo number_format($product['product_price']); ?></span>
                        <strong id="display-price" data-base-price="<?php echo $product['sale_price']; ?>" style="color: #e74a3b;">Rs. <?php echo number_format($product['sale_price']); ?></strong>
                    </p>
                <?php else: ?>
                    <p class="product-price" id="display-price" data-base-price="<?php echo $product['product_price']; ?>">Rs. <?php echo number_format($product['product_price']); ?></p>
                <?php endif; ?>
                <div class="product-description">
                    <p><?php echo nl2br(htmlspecialchars($product['product_description'])); ?></p>
                </div>

                <div class="product-options">
                    <div class="option-group">
                        <label>Size:</label>
                        <div class="size-selector">
                            <button class="size-btn active" data-size="50" data-multiplier="1">50ml</button>
                            <button class="size-btn" data-size="100" data-multiplier="2">100ml</button>
                            <input type="hidden" id="selected-size" value="50ml">
                        </div>
                    </div>
                    <div class="option-group">
                        <label>Quantity:</label>
                        <div class="quantity-selector">
                            <button type="button" onclick="updateQty(-1)">-</button>
                            <input type="number" id="qty" value="1" min="1" readonly>
                            <button type="button" onclick="updateQty(1)">+</button>
                        </div>
                    </div>
                </div>

                <?php $isOutOfStock = $product['product_stock'] <= 0; ?>
                <div class="action-buttons">
                    <?php if($isOutOfStock): ?>
                        <button class="btn btn-secondary btn-lg" disabled style="background:#ccc; border-color:#ccc; cursor:not-allowed;">Out of Stock</button>
                    <?php else: ?>
                        <?php $display_price = (!empty($product['sale_price']) && $product['sale_price'] > 0) ? $product['sale_price'] : $product['product_price']; ?>
                        <button class="btn btn-primary btn-lg add-to-cart-btn"
                                data-id="<?php echo $product['product_id']; ?>"
                                data-name="<?php echo htmlspecialchars($product['product_name']); ?>"
                                data-price="<?php echo $display_price; ?>"
                                data-image="<?php echo $images[0]; ?>">
                            Add to Cart
                        </button>
                        <button class="btn btn-outline btn-lg" id="buy-now-btn">Buy Now</button>
                    <?php endif; ?>
                </div>

                <div class="product-meta">
                    <p><strong>SKU:</strong> <?php echo isset($product['product_sku']) ? htmlspecialchars($product['product_sku']) : 'N/A'; ?></p>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name']); ?></p>
                    <p><strong>Brand:</strong> <?php echo htmlspecialchars($product['brand_name']); ?></p>
                    <p><strong>Stock:</strong> <?php echo $product['product_stock']; ?> units available</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="section reviews-section" id="reviews" style="background:#fff; padding: 60px 0; border-top: 1px solid #eee;">
        <div class="container">
            <h2 class="section-title" style="margin-bottom: 40px;">Customer Reviews (<?php echo $review_count; ?>)</h2>
            
            <div style="display: flex; gap: 50px; flex-wrap: wrap;">
                <!-- Review List -->
                <div style="flex: 2; min-width: 300px;">
                    <?php if ($review_count > 0): ?>
                        <?php while($rev = mysqli_fetch_assoc($reviews_result)): ?>
                            <div style="border-bottom: 1px solid #eee; padding-bottom: 20px; margin-bottom: 20px;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                    <strong style="color: var(--p-pink-dark);"><?php echo htmlspecialchars($rev['user_name']); ?></strong>
                                    <span style="color: #777; font-size: 0.8rem;"><?php echo date('M d, Y', strtotime($rev['created_at'])); ?></span>
                                </div>
                                <div style="color: #ffc107; margin-bottom: 10px; font-size: 0.9rem;">
                                    <?php for($i=1; $i<=5; $i++) echo $i <= $rev['rating'] ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?>
                                </div>
                                <p style="color: #555; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($rev['comment'])); ?></p>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="color: #777;">Be the first to review this luxury fragrance.</p>
                    <?php endif; ?>
                </div>

                <!-- Review Form -->
                <div style="flex: 1; min-width: 300px; background: #fafafa; padding: 30px; border-radius: 15px;">
                    <h3 style="margin-bottom: 20px; font-size: 1.2rem; color: var(--p-pink-dark);">Leave a Review</h3>
                    <form action="" method="POST">
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label style="display:block; margin-bottom:5px; font-size:14px;">Your Name</label>
                            <input type="text" name="reviewer_name" class="form-control" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;" placeholder="Full Name" value="<?php echo $_SESSION['user_name'] ?? ''; ?>">
                        </div>
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label style="display:block; margin-bottom:5px; font-size:14px;">Rating</label>
                            <select name="rating" class="form-control" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                                <option value="5">5 Stars - Excellent</option>
                                <option value="4">4 Stars - Very Good</option>
                                <option value="3">3 Stars - Good</option>
                                <option value="2">2 Stars - Fair</option>
                                <option value="1">1 Star - Poor</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label style="display:block; margin-bottom:5px; font-size:14px;">Your Experience</label>
                            <textarea name="comment" class="form-control" rows="4" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;" placeholder="Tell us what you think..."></textarea>
                        </div>
                        <button type="submit" name="submit_review" class="btn btn-primary" style="width: 100%;">Submit Review</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <section class="section related-products">
        <div class="container">
            <h2 class="section-title">You May Also Like</h2>
            <div class="product-grid">
                <?php
                $category_id = $product['category_id'];
                $related_query = "SELECT * FROM products WHERE category_id = $category_id AND product_id != $product_id LIMIT 4";
                $related_res = mysqli_query($connection, $related_query);
                if (mysqli_num_rows($related_res) > 0) {
                    while ($rel = mysqli_fetch_assoc($related_res)) {
                        $rel_img = 'productimages/' . $rel['product_image'];
                        ?>
                        <div class="product-card">
                            <div class="product-image">
                                <button class="wishlist-btn"><i class="far fa-heart"></i></button>
                                <img src="<?php echo $rel_img; ?>" alt="<?php echo htmlspecialchars($rel['product_name']); ?>">
                            </div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($rel['product_name']); ?></h3>
                                <p class="price">Rs. <?php echo number_format($rel['product_price']); ?></p>
                                <div class="product-actions">
                                    <button class="btn btn-outline add-to-cart-btn" 
                                            data-id="<?php echo $rel['product_id']; ?>"
                                            data-name="<?php echo htmlspecialchars($rel['product_name']); ?>"
                                            data-price="<?php echo $rel['product_price']; ?>"
                                            data-image="<?php echo $rel_img; ?>">Add to Cart</button>
                                    <a href="product_details.php?id=<?php echo $rel['product_id']; ?>" class="btn btn-primary">View</a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p>No related products found.</p>";
                }
                ?>
            </div>
        </div>
    </section>

    <?php include 'includes/frontfooter.php'; ?>

    <script>
    // Gallery Logic
    function changeImage(src, el) {
        document.getElementById('mainImg').src = src;
        document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
        el.classList.add('active');
    }

    // Quantity Logic
    function updateQty(delta) {
        const qtyInput = document.getElementById('qty');
        let current = parseInt(qtyInput.value);
        current += delta;
        if (current < 1) current = 1;
        qtyInput.value = current;
    }

    // Size & Price Logic
    document.querySelectorAll('.size-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // UI Toggle
            document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const size = this.dataset.size + 'ml';
            const multiplier = parseFloat(this.dataset.multiplier);
            const priceEl = document.getElementById('display-price');
            const basePrice = parseFloat(priceEl.dataset.basePrice);
            const newPrice = basePrice * multiplier;
            
            // Update Visuals
            priceEl.innerText = 'Rs. ' + newPrice.toLocaleString();

            const originalPriceEl = document.getElementById('original-price');
            if (originalPriceEl) {
                const baseOriginal = parseFloat(originalPriceEl.dataset.baseOriginal);
                originalPriceEl.innerText = 'Rs. ' + (baseOriginal * multiplier).toLocaleString();
            }
            document.getElementById('selected-size').value = size;
            
            // Update Add to Cart Button Data
            const addBtn = document.querySelector('.add-to-cart-btn');
            if (addBtn) {
                addBtn.dataset.price = newPrice;
                // Add size to name to distinguish in cart
                const originalName = "<?php echo htmlspecialchars($product['product_name']); ?>";
                addBtn.dataset.name = originalName + " (" + size + ")";
                // Update ID so they are separate cart items
                addBtn.dataset.id = "<?php echo $product['product_id']; ?>-" + size;
            }
        });
    });
    </script>


