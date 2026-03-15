<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PinkBlossom | Luxury Fragrances</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Outfit:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="vendor/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=5">

</head>

<body>

    <!-- Top Announcement Bar -->
    <div class="announcement-bar">
        <div class="announcement-content">
            <p class="active">Free Shipping on Orders Above Rs. 4000</p>
            <p>Luxury Fragrances at Affordable Prices</p>
            <p>Exclusive Gift Hampers Available</p>
        </div>
    </div>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container nav-container">
            <div class="logo">
                <a href="index.php">PinkBlossom</a>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="fragrances.php">Fragrances</a></li>
                <li><a href="perfume_oils.php">Perfume Oils</a></li>
                <li><a href="signature_perfumes.php">Signature Perfumes</a></li>
                <li><a href="fragrances_kit.php">Fragrances Kit</a></li>
                <li><a href="gift_hampers.php">Gift Hampers</a></li>
            </ul>
            <div class="nav-icons">
                <button class="search-btn search-btn-toggle"><i class="fas fa-search"></i></button>
                
                <div class="user-dropdown" style="position: relative; display: inline-block;">
                    <a href="javascript:void(0)" class="user-icon-btn"><i class="fas fa-user"></i></a>
                    <div class="user-dropdown-content" style="display: none; position: absolute; right: 0; background: #fff; box-shadow: 0 8px 16px rgba(0,0,0,0.1); border-radius: 8px; min-width: 150px; z-index: 1000; padding: 10px 0;">
                        <?php if(isset($_SESSION['user_name'])): ?>
                            <div style="padding: 10px 15px; border-bottom: 1px solid #eee; font-weight: 600; font-size: 14px; color: var(--p-pink-dark);">Hi, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?></div>
                            <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                                <a href="allusers.php" style="display: block; padding: 8px 15px; font-size: 13px; color: #333; text-decoration: none;">Admin Panel</a>
                            <?php else: ?>
                                <a href="my_orders.php" style="display: block; padding: 8px 15px; font-size: 13px; color: #333; text-decoration: none;">My Orders</a>
                            <?php endif; ?>
                            <a href="logout.php" style="display: block; padding: 8px 15px; font-size: 13px; color: #ff4d4d; text-decoration: none;">Logout</a>
                        <?php else: ?>
                            <a href="login.php" style="display: block; padding: 8px 15px; font-size: 13px; color: #333; text-decoration: none;">Login</a>
                            <a href="registration.php" style="display: block; padding: 8px 15px; font-size: 13px; color: #333; text-decoration: none;">Register</a>
                        <?php endif; ?>
                    </div>
                </div>

                <a href="javascript:void(0)" class="wishlist-icon-btn"><i class="far fa-heart"></i></a>
                <a href="#" class="cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="cart-count">0</span>
                </a>
                <button class="mobile-menu-btn"><i class="fas fa-bars"></i></button>
            </div>
        </div>
        <!-- Sliding Search Container -->
        <div class="search-container">
            <form action="search.php" method="GET" class="search-wrapper">
                <input type="text" name="q" placeholder="Search for fragrances..." required>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
            <button class="search-close"><i class="fas fa-times"></i></button>
        </div>
    </nav>

    <!-- Cart Sidebar -->
    <div class="cart-overlay"></div>
    <div class="cart-sidebar">
        <div class="cart-header">
            <h3>Shopping Bag</h3>
            <button class="close-cart-btn"><i class="fas fa-times"></i></button>
        </div>
        <div class="cart-items">
            <!-- Items will be injected by JS -->
            <div class="empty-cart-msg" style="text-align: center; margin-top: 50px; color: #777;">
                Your bag is empty.
            </div>
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span class="total-amount">Rs. 0</span>
            </div>
            <button class="checkout-btn">Checkout</button>
        </div>
    </div>

    <!-- Wishlist Sidebar -->
    <div class="wishlist-overlay"></div>
    <div class="wishlist-sidebar">
        <div class="wishlist-header">
            <h3>Your Wishlist</h3>
            <button class="close-wishlist-btn"><i class="fas fa-times"></i></button>
        </div>
        <div class="wishlist-items">
            <!-- Items will be injected by JS -->
            <div class="empty-wishlist-msg" style="text-align: center; margin-top: 50px; color: #777;">
                Your wishlist is empty.
            </div>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay"></div>
    <div class="mobile-menu">
        <div class="mobile-menu-header">
            <span>Menu</span>
            <button class="close-menu-btn"><i class="fas fa-times"></i></button>
        </div>
        <ul class="mobile-nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="fragrances.php">Fragrances</a></li>
            <li><a href="perfume_oils.php">Perfume Oils</a></li>
            <li><a href="signature_perfumes.php">Signature Perfumes</a></li>
            <li><a href="fragrances_kit.php">Fragrances Kit</a></li>
            <li><a href="gift_hampers.php">Gift Hampers</a></li>
        </ul>
    </div>
