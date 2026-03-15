<?php
include 'config.php';
$query = "SELECT p.* FROM products p JOIN categories c ON p.category_id = c.category_id WHERE c.category_name = 'signature perfeum'";
$res = mysqli_query($connection, $query);
while($row = mysqli_fetch_assoc($res)) {
    echo $row['product_name'] . " | " . $row['product_image'] . "\n";
}
?>
