<?php
// Prevent any accidental output before JSON
ob_start();

include 'config.php';
session_start();

if (!$connection) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

try {
    // Read JSON input
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!$data) {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'No data received by server']);
        exit;
    }

    $order_number = mysqli_real_escape_string($connection, $data['order_number'] ?? 'PB-ERR');

    $fname = mysqli_real_escape_string($connection, $data['fname'] ?? '');
    $lname = mysqli_real_escape_string($connection, $data['lname'] ?? '');
    $customer_name = trim($fname . ' ' . $lname);
    $email = mysqli_real_escape_string($connection, $data['email'] ?? '');
    $phone = mysqli_real_escape_string($connection, $data['phone'] ?? '');
    $address = mysqli_real_escape_string($connection, ($data['address'] ?? '') . ' ' . ($data['address2'] ?? ''));
    $city = mysqli_real_escape_string($connection, $data['city'] ?? '');
    $zip = mysqli_real_escape_string($connection, $data['zip'] ?? '');
    
    // Clean total amount
    $raw_total = $data['total_amount'] ?? '0';
    $total_amount = str_replace(['Rs.', 'Rs', ',', ' '], '', $raw_total);
    if (!is_numeric($total_amount)) $total_amount = 0;
    
    $payment_method = mysqli_real_escape_string($connection, $data['payment_method'] ?? 'unknown');
    $payment_details = mysqli_real_escape_string($connection, $data['payment_details'] ?? '');

    // Determine initial status
    $status = 'Pending';
    if ($payment_method === 'bank' || $payment_method === 'card') {
        $status = 'Awaiting Payment';
    }

    $user_id_val = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;

    if ($user_id_val !== null) {
        $sql = "INSERT INTO orders (order_number, user_id, customer_name, email, phone, address, city, zip, total_amount, payment_method, payment_details, status) 
                VALUES ('$order_number', $user_id_val, '$customer_name', '$email', '$phone', '$address', '$city', '$zip', '$total_amount', '$payment_method', '$payment_details', '$status')";
    } else {
        $sql = "INSERT INTO orders (order_number, customer_name, email, phone, address, city, zip, total_amount, payment_method, payment_details, status) 
                VALUES ('$order_number', '$customer_name', '$email', '$phone', '$address', '$city', '$zip', '$total_amount', '$payment_method', '$payment_details', '$status')";
    }

    if (mysqli_query($connection, $sql)) {
        $last_id = mysqli_insert_id($connection);
        
        // Insert Items
        if (isset($data['items']) && is_array($data['items'])) {
            foreach ($data['items'] as $item) {
                $product_name = mysqli_real_escape_string($connection, $item['name'] ?? 'Unknown Product');
                $quantity = (int)($item['quantity'] ?? 1);
                $price = str_replace(['Rs.', 'Rs', ',', ' '], '', $item['price'] ?? '0');
                
                $item_sql = "INSERT INTO order_items (order_id, product_name, quantity, price) 
                             VALUES ('$last_id', '$product_name', '$quantity', '$price')";
                
                if (!mysqli_query($connection, $item_sql)) {
                    // Optionally handle item insertion failure, e.g., log to a file
                }
            }
        }
        
        // Trigger Email Notification
        include_once 'email_helper.php';
        sendOrderConfirmation($last_id, $connection);
        
        ob_clean();
        echo json_encode(['success' => true, 'message' => 'Order placed successfully', 'order_id' => $order_number]);
    } else {
        $error_msg = mysqli_error($connection);
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $error_msg]);
    }

} catch (Exception $e) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Internal server error']);
}

if (isset($connection)) {
    mysqli_close($connection);
}
?>
