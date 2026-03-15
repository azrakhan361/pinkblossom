<?php
include 'includes/header.php';
include 'config.php';
?>

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">All Orders</h1>
    <p class="mb-4">View and manage customer orders here.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Order List</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Customer Type</th>
                            <th>Customer Info</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM orders ORDER BY created_at DESC";
                        $result = mysqli_query($connection, $query);

                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)){
                                $order_id = $row['id'];
                                // Fetch items for this order
                                $items_query = "SELECT * FROM order_items WHERE order_id = '$order_id'";
                                $items_result = mysqli_query($connection, $items_query);
                                $items_list = "";
                                while($item = mysqli_fetch_assoc($items_result)){
                                    $items_list .= $item['product_name'] . " (x" . $item['quantity'] . ")<br>";
                                }

                                echo "<tr>";
                                echo "<td><strong>#" . $row['order_number'] . "</strong></td>";
                                echo "<td>" . date('M d, Y', strtotime($row['created_at'])) . "</td>";
                                
                                // User Type
                                $u_id = $row['user_id'] ?? 0;
                                $user_badge = ($u_id != 0) ? '<span class="badge badge-success">Registered</span>' : '<span class="badge badge-secondary">Guest</span>';
                                echo "<td>" . $user_badge . "</td>";
                                
                                echo "<td>" . $row['customer_name'] . "<br><small>" . $row['email'] . "</small><br><small>" . $row['phone'] . "</small><br><small class='text-muted'>" . $row['address'] . ", " . $row['city'] . "</small></td>";
                                echo "<td>" . $items_list . "</td>";
                                echo "<td><strong>Rs. " . number_format($row['total_amount']) . "</strong></td>";
                                
                                // Payment
                                $pay_details = $row['payment_details'] ?? '';
                                $pay_info = $pay_details ? '<div style="background:#f8f9fa; padding:5px; border-radius:4px; margin-top:5px; font-size:0.8rem; border-left:3px solid var(--primary);">' . $pay_details . '</div>' : '';
                                echo "<td>" . strtoupper($row['payment_method']) . $pay_info . "</td>";

                                echo "<td>
                                    <select class='form-control status-select' data-id='" . $row['id'] . "' style='width: auto; padding: 5px; font-size: 0.9rem;'>
                                        <option value='Pending' " . ($row['status'] == 'Pending' ? 'selected' : '') . ">Pending</option>
                                        <option value='Awaiting Payment' " . ($row['status'] == 'Awaiting Payment' ? 'selected' : '') . ">Awaiting Payment</option>
                                        <option value='Processing' " . ($row['status'] == 'Processing' ? 'selected' : '') . ">Processing</option>
                                        <option value='Shipped' " . ($row['status'] == 'Shipped' ? 'selected' : '') . ">Shipped</option>
                                        <option value='Completed' " . ($row['status'] == 'Completed' ? 'selected' : '') . ">Completed</option>
                                        <option value='Cancelled' " . ($row['status'] == 'Cancelled' ? 'selected' : '') . ">Cancelled</option>
                                    </select>
                                </td>";
                                echo "<td>
                                    <button class='btn btn-danger btn-sm delete-btn' data-id='" . $row['id'] . "'>Delete</button>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center'>No orders found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Status Update Logic
    const statusSelects = document.querySelectorAll('.status-select');
    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const status = this.value;

            fetch('update_order_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id, status: status })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    alert('Status updated successfully');
                } else {
                    alert('Error updating status');
                }
            })
            .catch(err => console.error(err));
        });
    });

    // Delete Order Logic
    const deleteBtns = document.querySelectorAll('.delete-btn');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            if(confirm('Are you sure you want to delete this order?')) {
                const id = this.getAttribute('data-id');
                const row = this.closest('tr');

                fetch('delete_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        row.remove();
                        alert('Order deleted successfully');
                    } else {
                        alert('Error deleting order');
                    }
                })
                .catch(err => console.error(err));
            }
        });
    });
</script>

<?php
include 'includes/footer.php';
?>
