<?php
include 'config.php';
$query = "ALTER TABLE products ADD COLUMN sale_price INT(11) DEFAULT NULL AFTER product_price";
if(mysqli_query($connection, $query)) {
    echo "Successfully added sale_price column.";
} else {
    echo "Error adding column: " . mysqli_error($connection);
}
?>
