<?php
include 'includes/header.php'
?>
<?php
include "config.php";

$roles=mysqli_query($connection, "Select * from login");
$Idtobedeleted = $_GET["user_id"];
$userdata=mysqli_query($connection, "select * from users where user_id = $Idtobedeleted");

$userdata=mysqli_fetch_assoc($userdata);
 //update users
 if(isset($_POST["btnupdate"])){
    $fullname = $_POST["fullname"];
    $useremail = $_POST["useremail"];

   $res= mysqli_query($connection, "UPDATE `users` SET `user_name`='$fullname',`user_email`='$useremail' WHERE `user_id`=$Idtobedeleted");


   if($res){
     echo "<script>
            window.location.href = 'allusers.php?error=User Updated Successfully&messagetype=success';
        </script>";}
        else{
            echo "<script>
            window.location.href = 'allusers.php?error=Error Updating User&messagetype=danger';
        </script>";
        }
        
   
 }
?>
 <?php if(isset($_GET["error"]) && isset($_GET["messagetype"])) {?>
    <div class="alert alert-<?php echo $_GET["messagetype"]?> alert-dismissible fade show" role="alert">
  <strong><?php echo $_GET["error"]?></strong>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php }?>
   <div class="container-fluid">
      <!-- Default Card Example -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h1 class="h1 text-primary">Updated User</h1>
                                </div>
                                <div class="card-body">
                                   <form action=""  class="needs-validation" novalidate method="post">
        <div class="form-group mt-3">
            <label for="" class="form-label"> Full Name:</label>
            <input type="text" class="form-control" placeholder="Enter fullname" required name="fullname" value="<?php echo $userdata["user_name"]?>">
             <div class="invalid-feedback">
      please Enter correct fullname!
    </div>
        </div>
           <div class="form-group mt-3">
            <label for="" class="form-label">Email:</label>
            <input type="email" class="form-control" name="useremail" placeholder="Enter your email" required value="<?php echo $userdata["user_email"]?>">
             <div class="invalid-feedback">
      please Enter correct email!
    </div>
        </div>
        <div class="form-group">
            <input type="submit" value="Update User" name="btnupdate" class="btn btn-primary mt-3">
        </div>
       
    </form>
                                </div>
                            </div>
   </div>         
<?php
include 'includes/footer.php'
?>