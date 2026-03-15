<?php
include 'includes/header.php';
include 'config.php';
$categories=mysqli_query($connection, "SELECT * FROM categories;");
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
                    <h1 class="h1 font-weight-bold mb-2 text-gray-800">All Categories</h1>
                    <a href="addcategory.php" class="btn btn-primary">Add New Category</a>
                    </div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                    <th>Category ID </th>
                    <th>Category Name</th>
                    <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                  <th>Category ID </th>
                    <th>Category Name</th>
                    <th>Actions</th>

                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        foreach ($categories as $category) {
                                        
                                        ?>
                                       <tr>
    <td><?php echo $category['category_id']; ?></td>
    <td><?php echo $category['category_name']; ?></td>

    <td>
        <a href="editcategory.php?category_id=<?php echo $category['category_id']; ?>" 
           class="btn btn-warning btn-sm">
            <i class="fas fa-edit"></i>
        </a>

        <button type="button" class="btn btn-danger btn-sm" 
                data-toggle="modal" 
                data-target="#exampleModal<?php echo $category['category_id']; ?>">
            <i class="fas fa-trash"></i>
        </button>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal<?php echo $category['category_id']; ?>" tabindex="-1">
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
                        <a href="deletecategory.php?category_id=<?php echo $category['category_id']; ?>" 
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
<?php
include 'includes/footer.php'
?>