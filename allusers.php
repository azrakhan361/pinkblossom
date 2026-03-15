    <?php
include 'includes/header.php';
include 'config.php';
$usersdata=mysqli_query($connection, "SELECT * FROM `users` INNER JOIN login ON users.user_id=login.user_id;");
?>
<?php if(isset($_GET["error"]) && isset($_GET["messagetype"])) {?>
    <div class="alert alert-<?php echo $_GET["messagetype"]?> alert-dismissible fade show" role="alert">
  <strong><?php echo $_GET["error"]?></strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
<?php }?>
 <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                     <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h1 font-weight-bold mb-2 text-gray-800">All Users Registered</h1>
                    <a href="adduser.php" class="btn btn-primary">Add New Users</a>
                    </div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                    <th>User ID </th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>actions</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                 <th>User ID </th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Actions</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        foreach ($usersdata as $user) {
                                        
                                        ?>
                                        <tr>
                                            <td><?php echo $user['user_id'];?></td>
                                            <td><?php echo $user['user_name'];?></td>
                                            <td><?php echo $user['user_email'];?></td>
                                            <td>
                                                <a href="edituser.php?user_id=<?php echo $user['user_id'];?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>

                                                <!-- Button trigger modal -->
<button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#exampleModal<?php echo $user['user_id'];?>">
<i class="fas fa-trash"></i></button>
<!-- Modal -->
<div class="modal fade" id="exampleModal<?php echo $user['user_id'];?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Are You Sure You Want To Delete This Record</h1>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
 <a href="deleteuser.php?user_id=<?php echo $user['user_id'];?>" class="btn btn-danger">Confirm Deleted?</a></div>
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