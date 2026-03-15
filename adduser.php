<?php
include 'includes/header.php'
?>
<?php
include "config.php";

if (isset($_POST["btnregister"])) {

    $username     = $_POST["fullname"];
    $useremail    = $_POST["useremail"];
    $userpassword = $_POST["userpassword"];
    $usercpass    = $_POST["confirmuserpassword"];

    if ($userpassword != $usercpass) {
        echo "<script>
            window.location.href = 'adduser.php?error=Passwords do not match&messagetype=danger';
        </script>";
        exit;
    }

    $emailcheckQuery = mysqli_query(
        $connection,
        "SELECT * FROM users WHERE user_email='$useremail'"
    );

    if (mysqli_num_rows($emailcheckQuery) > 0) {
        echo "<script>
            window.location.href = 'adduser.php?error=Email already exists&messagetype=danger';
        </script>";
        exit;
    }

    $encryptedpass = password_hash($userpassword, PASSWORD_DEFAULT);

    $userQuery = "INSERT INTO users (user_name, user_email, user_pass)
                  VALUES ('$username', '$useremail', '$encryptedpass')";

    if (mysqli_query($connection, $userQuery)) {

        $user_id = mysqli_insert_id($connection);

        $loginQuery = "INSERT INTO login (user_id, user_email, user_password)
                       VALUES ('$user_id', '$useremail', '$encryptedpass')";
        mysqli_query($connection, $loginQuery);

        echo "<script>
            window.location.href = 'allusers.php';
        </script>";
        exit;

    } else {
        echo "<script>
            window.location.href = 'adduser.php?error=Something went wrong&messagetype=danger';
        </script>";
        exit;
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
                                    <h1 class="h1 text-primary">Add New Users</h1>
                                </div>
                                <div class="card-body">
                                   <form action=""  class="needs-validation" novalidate method="post">
        <div class="form-group mt-3">
            <label for="" class="form-label"> Full Name:</label>
            <input type="text" class="form-control" placeholder="Enter fullname" required name="fullname">
             <div class="invalid-feedback">
      please Enter correct fullname!
    </div>
        </div>
           <div class="form-group mt-3">
            <label for="" class="form-label">Email:</label>
            <input type="email" class="form-control" name="useremail" placeholder="Enter your email" required>
             <div class="invalid-feedback">
      please Enter correct email!
    </div>
        </div>
         <div class="form-group mt-3">
            <label for="" class="form-label">Password:</label>
            <input type="password" class="form-control" placeholder="Enter your password" required name="userpassword">
            <div class="invalid-feedback">
      please Enter correct Passward!
    </div>
        </div>
         <div class="form-group mt-3">
            <label for="" class="form-label">Confirm Password:</label>
            <input type="password" class="form-control" placeholder="Enter confirm password" required name="confirmuserpassword">
            <div class="invalid-feedback">
      please Enter correct confirm Passward!
    </div>
        </div>
        <div class="form-group">
            <input type="submit" value="Register" name="btnregister" class="btn btn-primary mt-3">
        </div>
       
    </form>
                                </div>
                            </div>
   </div>         
<?php
include 'includes/footer.php'
?>