<?php
include 'includes/header.php';
include 'config.php';

// Fetch Statistics
$total_users = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as count FROM users"))['count'];
$total_categories = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as count FROM categories"))['count'];
$total_brands = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as count FROM brands"))['count'];
$total_products = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as count FROM products"))['count'];
$total_orders = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as count FROM orders"))['count'];
$total_sales = mysqli_fetch_assoc(mysqli_query($connection, "SELECT SUM(total_amount) as total FROM orders WHERE status != 'Cancelled'"))['total'] ?? 0;
$pending_orders = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as count FROM orders WHERE status = 'Pending' OR status = 'Awaiting Payment'"))['count'];
?>

<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Admin Dashboard</h1>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Total Sales Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Sales (Earnings)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rs. <?php echo number_format($total_sales); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Orders Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Orders</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_orders; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Orders Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Orders</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pending_orders; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Products Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Products</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_products; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Users, Categories, Brands -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Store Overview</h6>
                </div>
                <div class="card-body">
                    <p><strong>Total Registered Users:</strong> <?php echo $total_users; ?></p>
                    <p><strong>Total Categories:</strong> <?php echo $total_categories; ?></p>
                    <p><strong>Total Brands:</strong> <?php echo $total_brands; ?></p>
                    <hr>
                    <a href="allorders.php" class="btn btn-primary btn-sm">Manage Orders</a>
                    <a href="allproducts.php" class="btn btn-secondary btn-sm">Manage Products</a>
                </div>
            </div>
        </div>
        
        <!-- Quick Links -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <a href="addproducts.php" class="btn btn-success btn-block"><i class="fas fa-plus"></i> Add Product</a>
                        </div>
                        <div class="col-md-4 mb-2">
                            <a href="addcategory.php" class="btn btn-info btn-block"><i class="fas fa-plus"></i> Add Category</a>
                        </div>
                        <div class="col-md-4 mb-2">
                            <a href="addbrands.php" class="btn btn-warning btn-block"><i class="fas fa-plus"></i> Add Brand</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
