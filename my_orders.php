<?php
include "config.php";
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION["user_id"])) {
    header("location: login.php?message=Please login to view your orders&messagetype=warning");
    exit;
}

$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["user_name"];

// Fetch user orders
$orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC";
$orders_result = mysqli_query($connection, $orders_query);

if (!$orders_result) {
    // Prevent blank page if query fails
    $row_count = 0;
    error_log("Database error in my_orders.php: " . mysqli_error($connection));
} else {
    $row_count = mysqli_num_rows($orders_result);
}

include 'frontheader.php';
?>

<!-- Style section remains the same -->
<style>
/* ... existing styles ... */
</style>

<main class="my-orders-section">
    <div class="container">
        <div class="section-header reveal">
            <h1 style="color: var(--p-pink-dark); margin-bottom: 10px;">My Orders</h1>
            <p>Welcome back, <?php echo htmlspecialchars($user_name); ?>. Track your luxury fragrance orders here.</p>
        </div>

        <div class="orders-card reveal">
            <?php if (isset($orders_result) && $orders_result && $row_count > 0): ?>
                <div class="table-responsive">
                    <table class="order-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = mysqli_fetch_assoc($orders_result)): 
                                $status_class = 'status-' . strtolower(str_replace(' ', '', $order['status'] ?? 'pending'));
                            ?>
                                <tr>
                                    <td><strong>#<?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                                    <td><?php echo date('M d, Y', strtotime($order['created_at'] ?? 'now')); ?></td>
                                    <td>Rs. <?php echo number_format($order['total_amount'] ?? 0); ?></td>
                                    <td>
                                        <span class="order-status <?php echo $status_class; ?>">
                                            <?php echo htmlspecialchars($order['status'] ?? 'Pending'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo ucfirst(htmlspecialchars($order['payment_method'] ?? 'N/A')); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-orders">
                    <i class="fas fa-shopping-bag"></i>
                    <h3>No orders yet</h3>
                    <p>Looks like you haven't placed any luxury orders yet.</p>
                    <a href="fragrances.php" class="btn btn-primary" style="margin-top: 20px;">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/frontfooter.php'; ?>
