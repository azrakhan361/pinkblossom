<?php
include 'config.php';

// Get product ID from URL
if (!isset($_GET['product_id'])) {
    header("Location: allproducts.php?error=Product ID missing&messagetype=danger");
    exit();
}

$product_id = $_GET['product_id'];

// Fetch product data
$product_query = mysqli_query($connection, "SELECT * FROM products WHERE product_id = $product_id");
if (mysqli_num_rows($product_query) == 0) {
    header("Location: allproducts.php?error=Product not found&messagetype=danger");
    exit();
}
$product = mysqli_fetch_assoc($product_query);

// Fetch categories and brands for dropdowns
$categories = mysqli_query($connection, "SELECT * FROM categories");
$brands = mysqli_query($connection, "SELECT * FROM brands");

// Handle form submission
if (isset($_POST['btnUpdate'])) {
    $product_name = mysqli_real_escape_string($connection, $_POST['product_name']);
    $product_description = mysqli_real_escape_string($connection, $_POST['product_description']);
    $product_price = mysqli_real_escape_string($connection, $_POST['product_price']);
    $sale_price = !empty($_POST['sale_price']) ? mysqli_real_escape_string($connection, $_POST['sale_price']) : "NULL";
    $product_stock = mysqli_real_escape_string($connection, $_POST['product_stock']);
    $category_id = $_POST['category_id'];
    $brand_id = $_POST['brand_id'];

    // Handle image 1 upload
    if (!empty($_FILES['product_image']['name'])) {
        $image_name = time() . '_1_' . $_FILES['product_image']['name'];
        $target = 'productimages/' . $image_name;
        move_uploaded_file($_FILES['product_image']['tmp_name'], $target);
    } else {
        $image_name = $product['product_image']; // keep old image
    }

    // Handle image 2 upload (For hover effect)
    if (!empty($_FILES['product_image_2']['name'])) {
        $image_name_2 = time() . '_2_' . $_FILES['product_image_2']['name'];
        $target_2 = 'productimages/' . $image_name_2;
        move_uploaded_file($_FILES['product_image_2']['tmp_name'], $target_2);
    } else {
        $image_name_2 = $product['product_image_2']; // keep old image
    }

    $update_query = mysqli_query($connection, "UPDATE products SET 
        product_name='$product_name',
        product_description='$product_description',
        product_price='$product_price',
        sale_price=$sale_price,
        product_stock='$product_stock',
        category_id='$category_id',
        brand_id='$brand_id',
        product_image='$image_name',
        product_image_2='$image_name_2'
        WHERE product_id=$product_id
    ");

    if ($update_query) {
        header("Location: allproducts.php?error=Product updated successfully&messagetype=success");
        exit();
    } else {
        $error_msg = "Error updating product: " . mysqli_error($connection);
    }
}
include 'includes/header.php';

?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Product</h1>

    <?php if(isset($error_msg)) { ?>
        <div class="alert alert-danger"><?php echo $error_msg; ?></div>
    <?php } ?>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Product Name</label>
                    <input type="text" name="product_name" class="form-control" value="<?php echo $product['product_name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Product Description</label>
                    <textarea name="product_description" class="form-control" rows="4" required><?php echo $product['product_description']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Product Original Price</label>
                    <input type="number" name="product_price" class="form-control" value="<?php echo $product['product_price']; ?>" required>
                </div>

                <div class="mb-3 text-danger">
                    <label class="font-weight-bold">Sale Price (Optional - Leave blank to remove discount)</label>
                    <input type="number" name="sale_price" class="form-control" style="border: 2px solid #e74a3b;" value="<?php echo $product['sale_price']; ?>" placeholder="Enter discounted price">
                </div>

                <div class="mb-3">
                    <label>Product Stock</label>
                    <input type="number" name="product_stock" class="form-control" value="<?php echo $product['product_stock']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <?php foreach($categories as $category) { ?>
                            <option value="<?php echo $category['category_id']; ?>" <?php if($category['category_id'] == $product['category_id']) echo "selected"; ?>>
                                <?php echo $category['category_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Brand</label>
                    <select name="brand_id" class="form-control" required>
                        <?php foreach($brands as $brand) { ?>
                            <option value="<?php echo $brand['brand_id']; ?>" <?php if($brand['brand_id'] == $product['brand_id']) echo "selected"; ?>>
                                <?php echo $brand['brand_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="font-weight-bold">Main Product Image</label>
                        <div class="image-upload-wrapper">
                            <div class="preview-container">
                                <img id="imgPreview" src="productimages/<?php echo $product['product_image']; ?>" class="upload-preview" alt="Preview" style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px; border: 1px solid #ddd;">
                            </div>
                            <div class="custom-file-premium mt-2">
                                <input type="file" name="product_image" id="product_image" class="d-none" onchange="previewImage(this, 'imgPreview')">
                                <label for="product_image" class="btn btn-outline-primary btn-block">
                                    <i class="fas fa-image mr-2"></i> Change Main Image
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="font-weight-bold">Hover Image (Secondary)</label>
                        <div class="image-upload-wrapper">
                            <div class="preview-container">
                                <?php 
                                    $hover_img = !empty($product['product_image_2']) ? 'productimages/' . $product['product_image_2'] : 'img/frontend/placeholder.png';
                                ?>
                                <img id="imgPreview2" src="<?php echo $hover_img; ?>" class="upload-preview" alt="Preview" style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px; border: 1px solid #ddd;">
                            </div>
                            <div class="custom-file-premium mt-2">
                                <input type="file" name="product_image_2" id="product_image_2" class="d-none" onchange="previewImage(this, 'imgPreview2')">
                                <label for="product_image_2" class="btn btn-outline-info btn-block">
                                    <i class="fas fa-magic mr-2"></i> Change Hover Image
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                function previewImage(input, previewId) {
                    if (input.files && input.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            document.getElementById(previewId).setAttribute('src', e.target.result);
                        }
                        reader.readAsDataURL(input.files[0]);
                    }
                }
                </script>

                <button type="submit" name="btnUpdate" class="btn btn-success">Update Product</button>
                <a href="allproducts.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
