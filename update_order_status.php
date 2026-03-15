<?php
include 'config.php';

header('Content-Type: application/json');

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (isset($data['id']) && isset($data['status'])) {
    $id = (int)$data['id'];
    $status = mysqli_real_escape_string($connection, $data['status']);

    $query = "UPDATE orders SET status = '$status' WHERE id = $id";
    
    if (mysqli_query($connection, $query)) {
        // Trigger Email Notification
        include_once 'email_helper.php';
        sendStatusUpdateEmail($id, $status, $connection);
        
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($connection)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
}

mysqli_close($connection);
?>
