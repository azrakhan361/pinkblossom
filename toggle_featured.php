<?php
include 'config.php';

// Get JSON input
$input = file_get_contents("php://input");
$data = json_decode($input, true);

file_put_contents('debug_toggle.txt', date('Y-m-d H:i:s') . " - Input: " . $input . "\n", FILE_APPEND);

if(isset($data['id']) && isset($data['status'])) {
    $id = intval($data['id']);
    $status = intval($data['status']);
    $type = isset($data['type']) ? $data['type'] : 'featured';
    
    $column = 'is_featured';
    if($type === 'bestseller') {
        $column = 'is_bestseller';
    }

    $query = "UPDATE products SET $column = $status WHERE product_id = $id";
    if(mysqli_query($connection, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($connection)]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
}
?>
