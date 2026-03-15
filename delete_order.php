<?php
include 'config.php';

header('Content-Type: application/json');

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (isset($data['id'])) {
    $id = (int)$data['id'];

    $query = "DELETE FROM orders WHERE id = $id";
    
    if (mysqli_query($connection, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($connection)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
}

mysqli_close($connection);
?>
