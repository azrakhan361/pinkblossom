<?php
include "includes/header.php";
include "config.php";

$categories = mysqli_query($connection, "SELECT * FROM categories");
$brands = mysqli_query($connection, "SELECT * FROM brands");

//add product
if(isset($_POST['btnproduct'])){
    $productname = $_POST['productname'];
    $productprice = $_POST['productprice'];
    $saleprice = !empty($_POST['saleprice']) ? $_POST['saleprice'] : "NULL";
    $productstock = $_POST['productstock'];
    $productcategory = $_POST['productcategory'];
    $productbrand = $_POST['productbrand'];
    $productdescription = $_POST['productdescription'];
    
    // Handle main product image
    $productimage = time(). '_' .  $_FILES['productimage']['name'];
    $productimage_tmp = $_FILES['productimage']['tmp_name'];
    $isMoved = move_uploaded_file($productimage_tmp, "productimages/". $productimage);
    
    // Handle additional images
    $productimage2 = '';
    $productimage3 = '';
    $productimage4 = '';
    
    if(isset($_FILES['productimage2']) && $_FILES['productimage2']['name'] != '') {
        $productimage2 = time(). '_2_' . $_FILES['productimage2']['name'];
        move_uploaded_file($_FILES['productimage2']['tmp_name'], "productimages/". $productimage2);
    }
    
    if(isset($_FILES['productimage3']) && $_FILES['productimage3']['name'] != '') {
        $productimage3 = time(). '_3_' . $_FILES['productimage3']['name'];
        move_uploaded_file($_FILES['productimage3']['tmp_name'], "productimages/". $productimage3);
    }
    
    if(isset($_FILES['productimage4']) && $_FILES['productimage4']['name'] != '') {
        $productimage4 = time(). '_4_' . $_FILES['productimage4']['name'];
        move_uploaded_file($_FILES['productimage4']['tmp_name'], "productimages/". $productimage4);
    }
    
    if($isMoved){
        $res=mysqli_query($connection, "INSERT INTO products (product_name, product_price, sale_price, product_stock, category_id, brand_id, product_description, product_image, product_image_2, product_image_3, product_image_4) VALUES ('$productname', '$productprice', $saleprice, '$productstock', '$productcategory', '$productbrand', '$productdescription', '$productimage', '$productimage2', '$productimage3', '$productimage4')");
        if($res){
            echo "<script>
            window.location.href = 'allproducts.php?error=Product Added Successfully&messagetype=success';
        </script>";
        }
        else{
            echo "<script>
            window.location.href = 'allproducts.php?error=Something went wrong!&messagetype=danger';
        </script>";
        }
        
    } else{
         echo "<script>
        window.location.href = 'allproducts.php?error=Failed to upload image!&messagetype=danger';
    </script>";
        }
}
?>


  <!-- Default Card Example -->
                            <div class="container-fluid">
                                <div class="card mb-4">
                                <div class="card-header">
                                    <h1 class="text-primary">Add New Product</h1>
                                </div>
                                <div class="card-body">
                                    <form  method="post" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="product_name">Product Name</label>
                                            <input type="text" class="form-control" name="productname" placeholder="Enter product name" required> 
                                        </div>
                                          <div class="form-group">
                                            <label class="font-weight-bold">Product Image</label>
                                            <div class="image-upload-wrapper">
                                                <div class="preview-container" id="previewBox" style="display: none;">
                                                    <img id="imgPreview" src="#" class="upload-preview" alt="Preview" style="width: 200px; height: 200px; object-fit: cover; border-radius: 12px;">
                                                </div>
                                                <div class="custom-file-premium">
                                                    <input type="file" name="productimage" id="productimage" onchange="previewImage(this, 'previewBox', 'imgPreview')" required>
                                                    <label for="productimage">
                                                        <i class="fas fa-cloud-upload-alt mr-2"></i> Choose Main Image (Required)
                                                    </label>
                                                    <p class="text-muted small mt-2">Select a high-quality product image</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Additional Image 2 -->
                                        <div class="form-group">
                                            <label class="font-weight-bold">Product Image 2 (Optional)</label>
                                            <div class="image-upload-wrapper">
                                                <div class="preview-container" id="previewBox2" style="display: none;">
                                                    <img id="imgPreview2" src="#" class="upload-preview" alt="Preview" style="width: 200px; height: 200px; object-fit: cover; border-radius: 12px;">
                                                </div>
                                                <div class="custom-file-premium">
                                                    <input type="file" name="productimage2" id="productimage2" onchange="previewImage(this, 'previewBox2', 'imgPreview2')">
                                                    <label for="productimage2">
                                                        <i class="fas fa-cloud-upload-alt mr-2"></i> Choose Image 2
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Additional Image 3 -->
                                        <div class="form-group">
                                            <label class="font-weight-bold">Product Image 3 (Optional)</label>
                                            <div class="image-upload-wrapper">
                                                <div class="preview-container" id="previewBox3" style="display: none;">
                                                    <img id="imgPreview3" src="#" class="upload-preview" alt="Preview" style="width: 200px; height: 200px; object-fit: cover; border-radius: 12px;">
                                                </div>
                                                <div class="custom-file-premium">
                                                    <input type="file" name="productimage3" id="productimage3" onchange="previewImage(this, 'previewBox3', 'imgPreview3')">
                                                    <label for="productimage3">
                                                        <i class="fas fa-cloud-upload-alt mr-2"></i> Choose Image 3
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Additional Image 4 -->
                                        <div class="form-group">
                                            <label class="font-weight-bold">Product Image 4 (Optional)</label>
                                            <div class="image-upload-wrapper">
                                                <div class="preview-container" id="previewBox4" style="display: none;">
                                                    <img id="imgPreview4" src="#" class="upload-preview" alt="Preview" style="width: 200px; height: 200px; object-fit: cover; border-radius: 12px;">
                                                </div>
                                                <div class="custom-file-premium">
                                                    <input type="file" name="productimage4" id="productimage4" onchange="previewImage(this, 'previewBox4', 'imgPreview4')">
                                                    <label for="productimage4">
                                                        <i class="fas fa-cloud-upload-alt mr-2"></i> Choose Image 4
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <script>
                                        function previewImage(input, previewBoxId, imgPreviewId) {
                                            if (input.files && input.files[0]) {
                                                var reader = new FileReader();
                                                reader.onload = function(e) {
                                                    document.getElementById(previewBoxId).style.display = 'inline-block';
                                                    document.getElementById(imgPreviewId).setAttribute('src', e.target.result);
                                                }
                                                reader.readAsDataURL(input.files[0]);
                                            }
                                        }
                                        </script>
                                        <div class="form-group">
                                            <label for="product_price">Product Price in PKR</label>
                                            <input type="number" class="form-control"  name="productprice" placeholder="Enter original price" required>
                                        </div>
                                        <div class="form-group text-danger">
                                            <label for="sale_price" class="font-weight-bold">Sale Price (Optional - Leave blank if no discount)</label>
                                            <input type="number" class="form-control" style="border: 2px solid #e74a3b;" name="saleprice" placeholder="Enter discounted price (e.g. 1500)">
                                        </div>
                                        <div class="form-group">
                                            <label for="product_quantity">Product Stock</label>
                                            <input type="number" class="form-control"  name="productstock" placeholder="Enter product stock" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="product_description">Product Description</label>
                                            <textarea class="form-control" style="height: 200px;"  name="productdescription" placeholder="Enter product description"  required></textarea>
                                        </div>
                                         <div class="form-group">
                                            <label for="product_category">Product Category</label>
                                           <select class="form-control" name="productcategory" required>
    <option selected disabled>--Select product category--</option>
    <?php while($category = mysqli_fetch_assoc($categories)) { ?>
        <option value="<?php echo $category['category_id']; ?>">
            <?php echo $category['category_name']; ?>
        </option>
    <?php } ?>
</select>
<!-- brand -->
 <div class="form-group mt-3">
                                            <label for="product_brand">Product Brands</label>
                                           <select class="form-control" name="productbrand" required>
    <option selected disabled>--Select product brands--</option>
    <?php while($brand = mysqli_fetch_assoc($brands)) { ?>
        <option value="<?php echo $brand['brand_id']; ?>">
            <?php echo $brand['brand_name']; ?>
        </option>
    <?php } ?>
</select>
<div class="form-group">
    <input type="submit" value="Add Product" name="btnproduct" class="btn btn-primary mt-5">
</div>

                                        </div>
                                    
                                </div>
                            </div>
                            </div>
                            
<?php
include "includes/footer.php";
?>