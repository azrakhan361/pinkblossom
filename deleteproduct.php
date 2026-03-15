<?php
include 'config.php';

$idtpbedeleted = $_GET['product_id'];

// Get product image
$product_image = mysqli_query($connection, "SELECT product_image FROM products WHERE product_id = $idtpbedeleted");
$product_image = mysqli_fetch_assoc($product_image);

// Delete the image file if it exists
$imagepath = "products/" . $product_image['product_image'];
if (file_exists($imagepath)) {
    unlink($imagepath);
}

// Delete the product from database
$res = mysqli_query($connection, "DELETE FROM products WHERE product_id = $idtpbedeleted");

// Show success or error alert
if ($res) {
    echo "<script>
            window.location.href = 'allproducts.php?error=Product Deleted Successfully&messagetype=success';
          </script>";
} else {
    echo "<script>
            window.location.href = 'allproducts.php?error=Product Deletion Failed&messagetype=danger';
          </script>";
}
?>
