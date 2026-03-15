<?php
include 'includes/header.php';
include 'config.php';
$products=mysqli_query($connection, "SELECT * FROM `products` INNER JOIN categories ON
Products.category_id = categories.category_id INNER JOIN brands ON
products.brand_id = brands.brand_id;");
?>
<?php if(isset($_GET["error"]) && isset($_GET["messagetype"])) {?>
    <div class="alert alert-<?php echo $_GET["messagetype"]?> alert-dismissible fade show" role="alert">
  <strong><?php echo $_GET["error"]?></strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
</div>
<?php }?>
 <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                     <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h1 font-weight-bold mb-2 text-gray-800">All Products</h1>
                    <a href="addproducts.php" class="btn btn-primary">Add New Product</a>
                    </div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Images</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Featured</th>
                    <th>Best Seller</th>
                    <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Images</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th>Brand</th>

                    <th>Actions</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        foreach ($products as $product) {
                                        
                                        ?>
                                       <tr>
    <td><?php echo $product['product_id']; ?></td>
    <td><?php echo $product['product_name']; ?></td>
    <td>
        <img src ="productimages/<?php echo $product["product_image"]; ?>" alt="" style= "width: 100px;">
    </td>
<td><?php echo $product['product_description']; ?></td>
    <td><?php echo $product['product_price']; ?></td>
    <td><?php echo $product['product_stock']; ?></td>
    <td><?php echo $product['category_name']; ?></td>
    <td><?php echo $product['brand_name']; ?></td>
    <td>
        <div class="custom-control custom-switch">
            <input type="checkbox" class="custom-control-input featured-toggle" 
                   id="featuredSwitch<?php echo $product['product_id']; ?>" 
                   data-id="<?php echo $product['product_id']; ?>" 
                   data-type="featured"
                   <?php echo (isset($product['is_featured']) && $product['is_featured'] == 1) ? 'checked' : ''; ?>>
            <label class="custom-control-label" for="featuredSwitch<?php echo $product['product_id']; ?>"></label>
        </div>
    </td>
    <td>
        <div class="custom-control custom-switch">
            <input type="checkbox" class="custom-control-input bestseller-toggle" 
                   id="bestsellerSwitch<?php echo $product['product_id']; ?>" 
                   data-id="<?php echo $product['product_id']; ?>" 
                   data-type="bestseller"
                   <?php echo (isset($product['is_bestseller']) && $product['is_bestseller'] == 1) ? 'checked' : ''; ?>>
            <label class="custom-control-label" for="bestsellerSwitch<?php echo $product['product_id']; ?>"></label>
        </div>
    </td>
<td>
    <div class="d-flex">
        <!-- Edit Button -->
        <a href="updatepro.php?product_id=<?php echo $product['product_id']; ?>" 
           class="btn btn-warning btn-sm mr-2">
            <i class="fas fa-edit"></i>
        </a>

        <!-- Delete Button -->
        <button type="button" class="btn btn-danger btn-sm" 
                data-toggle="modal" 
                data-target="#exampleModal<?php echo $product['product_id']; ?>">
            <i class="fas fa-trash"></i>
        </button>
    </div>

    <!-- Modal (keep outside of d-flex to not break layout) -->
    <div class="modal fade" id="exampleModal<?php echo $product['product_id']; ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5">
                        Are You Sure You Want To Delete This Record?
                    </h1>
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                    <a href="deleteproduct.php?product_id=<?php echo $product['product_id']; ?>" 
                       class="btn btn-danger">
                        Confirm Delete
                    </a>
                </div>
            </div>
        </div>
    </div>
</td>

</tr>
<?php
}
?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>

<script>
    document.addEventListener('change', function(e) {
        if(e.target && (e.target.classList.contains('featured-toggle') || e.target.classList.contains('bestseller-toggle'))) {
            const toggle = e.target;
            const id = toggle.getAttribute('data-id');
            const status = toggle.checked ? 1 : 0;
            const type = toggle.getAttribute('data-type');
            
            // Debug
            console.log('Toggling:', type, 'ID:', id, 'Status:', status);

            fetch('toggle_featured.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id, status: status, type: type })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    console.log('Status updated successfully');
                } else {
                    console.error('Server error:', data.error);
                    alert('Error updating status: ' + (data.error || 'Unknown error'));
                    toggle.checked = !toggle.checked; // Revert
                }
            })
            .catch(error => {
                console.error('Network Error:', error);
                alert('Connection error. Check console.');
                toggle.checked = !toggle.checked; // Revert
            });
        }
    });
</script>
<?php
include 'includes/footer.php'
?>