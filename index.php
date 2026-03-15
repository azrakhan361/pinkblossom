<?php include 'frontheader.php'; ?>

    <!-- Hero Banner Slider -->
    <div class="hero-slider">
        <div class="slide active" style="background-image: url('img/frontend/Gemini_Generated_Image_z42itdz42itdz42i.png');">
            <div class="hero-content">
                <h1>Essence of Nature</h1>
                <p>Discover the purest fragrances derived from nature's finest blooms.</p>
                <a href="fragrances.php" class="btn btn-primary">Shop Now</a>
            </div>
        </div>
        <div class="slide" style="background-image: url('img/frontend/Gemini_Generated_Image_s86tqks86tqks86t.png');">
            <div class="hero-content">
                <h1>Luxury Redefined</h1>
                <p>Experience the art of perfumery with our exclusive collection.</p>
                <a href="#luxury" class="btn btn-primary">Explore Luxury</a>
            </div>
        </div>
        <div class="slide" style="background-image: url('img/frontend/Gemini_Generated_Image_acva8oacva8oacva.png');">
            <div class="hero-content">
                <h1>Timeless Elegance</h1>
                <p>Scents that leave a lasting impression wherever you go.</p>
                <a href="signature_perfumes.php" class="btn btn-primary">View Signature</a>
            </div>
        </div>
        <div class="slide" style="background-image: url('img/frontend/Gemini_Generated_Image_m2b897m2b897m2b8.png');">
            <div class="hero-content">
                <h1>Gift of Love</h1>
                <p>Perfect gifts for your special ones, wrapped with care.</p>
                <a href="gift_hampers.php" class="btn btn-white">Shop Gifts</a>
            </div>
        </div>
        <!-- No Controls or Dots as requested -->
    </div>



    <!-- Featured Products -->
    <section id="products" class="section">
        <div class="container">
            <h2 class="section-title reveal">Featured Products</h2>

            <?php 
            include 'config.php';
            $query = "SELECT * FROM products WHERE is_featured = 1 LIMIT 8";
            $result = mysqli_query($connection, $query);
            ?>

            <div class="product-grid">
                <?php foreach($result as $product): 
                    $isOutOfStock = $product['product_stock'] <= 0;
                ?>
                <!-- Product Card -->
                <div class="product-card reveal">
                    <div class="product-image">
                        <button class="wishlist-btn"><i class="far fa-heart"></i></button>
                        <img src="productimages/<?php echo $product['product_image']; ?>" class="main-image" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php if(!empty($product['product_image_2'])): ?>
                            <img src="productimages/<?php echo $product['product_image_2']; ?>" class="hover-image" alt="<?php echo htmlspecialchars($product['product_name']); ?> Hover">
                        <?php endif; ?>
                        <?php if($isOutOfStock): ?>
                            <span class="badge out-of-stock">Out of Stock</span>
                        <?php elseif(!empty($product['sale_price']) && $product['sale_price'] > 0): ?>
                            <span class="badge sale" style="background: #e74a3b; color: #fff; padding: 4px 10px; border-radius: 4px; font-weight: bold; position: absolute; top: 10px; left: 10px; z-index: 2;">SALE</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                        <p class="price">Rs. <?php echo number_format($product['product_price']); ?></p>
                        <div class="product-actions">
                            <?php if($isOutOfStock): ?>
                                <button class="btn btn-outline" disabled style="cursor: not-allowed; opacity: 0.6;">Out of Stock</button>
                            <?php else: ?>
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
            </div>
        </div>
    </section>

    <!-- Luxury Fragrances -->
    <section id="luxury" class="section luxury-fragrances">
        <div class="container luxury-container">
            <div class="luxury-image reveal">
                <img src="img/frontend/Gemini_Generated_Image_faj0vwfaj0vwfaj0 (1).png" alt="Luxury Collection">
            </div>
            <div class="luxury-content reveal">
                <h2>Luxury Fragrances</h2>
                <p>Indulge in our exclusive collection of premium perfumes, crafted with the finest ingredients from
                    around the world. Elevate your presence.</p>
                <a href="#" class="btn btn-primary">Explore Collection</a>
            </div>
        </div>
    </section>

    <!-- Signature Perfumes Redesign -->
    <section id="signature" class="section signature-perfumes">
        <div class="container">
            <h2 class="section-title reveal">The Signature Collection</h2>
            
            <div class="signature-grid">
                <!-- Signature Item 1 -->
                <div class="signature-card reveal" onclick="location.href='signature_perfumes.php'">
                    <div class="card-inner">
                        <img src="img/frontend/sig1.png" alt="Midnight Bloom">
                        <div class="card-overlay">
                            <div class="card-content">
                                <span class="card-tag">Exclusive</span>
                                <h3>Midnight Bloom</h3>
                                <p>A mysterious blend of night-blooming jasmine and deep musk.</p>
                                <a href="signature_perfumes.php" class="btn-discover">Discover <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Signature Item 2 -->
                <div class="signature-card reveal" onclick="location.href='signature_perfumes.php'">
                    <div class="card-inner">
                        <img src="img/frontend/hero2.png" alt="Royal Essence">
                        <div class="card-overlay">
                            <div class="card-content">
                                <span class="card-tag">Premium</span>
                                <h3>Royal Essence</h3>
                                <p>The ultimate expression of luxury and sophistication.</p>
                                <a href="signature_perfumes.php" class="btn-discover">Discover <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Signature Item 3 -->
                <div class="signature-card reveal" onclick="location.href='signature_perfumes.php'">
                    <div class="card-inner">
                        <img src="img/frontend/sig2.png" alt="Golden Amber">
                        <div class="card-overlay">
                            <div class="card-content">
                                <span class="card-tag">Timeless</span>
                                <h3>Golden Amber</h3>
                                <p>Warm, radiant, and unforgettable notes of pure amber.</p>
                                <a href="signature_perfumes.php" class="btn-discover">Discover <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

           
        </div>
    </section>

    <!-- Gift Hampers -->
    <section id="hampers" class="section gift-hampers">
        <div class="gift-bg" style="background-image: url('img/frontend/gift_bg.png');">
            <div class="gift-content">
                <h2>Exquisite Gift Hampers</h2>
                <p>Perfectly curated for your loved ones. Make every moment special with PinkBlossom.</p>
                <a href="gift_hampers.php" class="btn btn-white">Shop Gifts</a>
            </div>
        </div>
    </section>

    <!-- Best Sellers -->
    <section id="bestsellers" class="section best-sellers">
        <div class="container">
            <h2 class="section-title">Best Sellers</h2>
            <div class="product-grid">
                <?php 
                $best_sellers_query = "SELECT * FROM products WHERE is_bestseller = 1 LIMIT 4";
                $result_bs = mysqli_query($connection, $best_sellers_query);
                
                if(mysqli_num_rows($result_bs) > 0) {
                    while($product = mysqli_fetch_assoc($result_bs)) {
                        $isOutOfStock = $product['product_stock'] <= 0;
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="productimages/<?php echo $product['product_image']; ?>" class="main-image" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php if(!empty($product['product_image_2'])): ?>
                            <img src="productimages/<?php echo $product['product_image_2']; ?>" class="hover-image" alt="<?php echo htmlspecialchars($product['product_name']); ?> Hover">
                        <?php endif; ?>
                        <?php if($isOutOfStock): ?>
                            <span class="badge out-of-stock">Out of Stock</span>
                        <?php elseif(!empty($product['sale_price']) && $product['sale_price'] > 0): ?>
                            <span class="badge sale" style="background: #e74a3b; color: #fff; padding: 4px 10px; border-radius: 4px; font-weight: bold; position: absolute; top: 10px; left: 10px; z-index: 2;">SALE</span>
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
                <?php 
                    }
                } else {
                    echo "<p class='text-center w-100'>No Best Sellers found.</p>";
                }
                ?>
            </div>
        </div>
    </section>

    <?php include 'includes/frontfooter.php'; ?>
