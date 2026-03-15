<?php
include "config.php";

if(isset($_POST["btnregister"])){

    $username = $_POST["fullname"];
    $useremail = $_POST["useremail"];
    $userpassword = $_POST["userpassword"];
    $usercpass = $_POST["confirmuserpassword"];

    if ($userpassword != $usercpass) {
        header("location:registration.php?error=Passwords do not match&messagetype=danger");
        exit;
    }

    $emailcheckQuery = mysqli_query($connection,
        "SELECT * FROM users WHERE user_email='$useremail'"
    );

    if (mysqli_num_rows($emailcheckQuery) > 0) {
        header("location:registration.php?error=Email already exists&messagetype=danger");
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

        header("location:login.php?message=Registration successful! Please login.&messagetype=success");
        exit;

    } else {
        header("location:registration.php?error=Something went wrong&messagetype=danger");
        exit;
    }
}

include 'frontheader.php'; 
?>

<main class="auth-page-main">
    <div class="container">
        <div class="auth-form-container reveal">
            <div class="auth-header-integrated">
                <h2>Create an Account</h2>
                <p>Sign up to PinkBlossom today and experience luxury fragrances like never before.</p>
            </div>

            <?php if(isset($_GET["error"]) && isset($_GET["messagetype"])) {?>
            <div class="alert alert-<?php echo $_GET["messagetype"]?> alert-dismissible fade show text-start" role="alert">
                <small><?php echo $_GET["error"]?></small>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php }?>
            
            <form action="" class="needs-validation auth-form-integrated" novalidate method="post">
                <div class="form-group reveal">
                    <label for="fullname" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="fullname" placeholder="Enter your full name" required name="fullname">
                    <div class="invalid-feedback">Name is required.</div>
                </div>
                
                <div class="form-group reveal">
                    <label for="useremail" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="useremail" name="useremail" placeholder="Enter your email" required>
                    <div class="invalid-feedback">Valid email is required.</div>
                </div>
                
                <div class="form-group reveal">
                    <label for="userpassword" class="form-label">Password</label>
                    <input type="password" class="form-control" id="userpassword" placeholder="Create a strong password" required name="userpassword">
                    <div class="invalid-feedback">Password is required.</div>
                </div>
                
                <div class="form-group reveal">
                    <label for="confirmuserpassword" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="confirmuserpassword" placeholder="Confirm your password" required name="confirmuserpassword">
                    <div class="invalid-feedback">Please confirm your password.</div>
                </div>
                
                <div class="form-group">
                    <input type="submit" value="Create Account" name="btnregister" class="auth-submit-btn">
                </div>
                
                <div class="auth-footer-integrated">
                    <p>Already a member? <a href="login.php">Sign In</a></p>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})()
</script>

<?php include 'includes/frontfooter.php'; ?>