<?php
include "config.php";
session_start();

if(isset($_POST["loginbtn"])){
    $loginemail = $_POST["email"];
    $loginpass = $_POST["password"];

    // 1. MASTER ADMIN CHECK (PRIORITY)
    if ($loginemail === MASTER_ADMIN_EMAIL && $loginpass === MASTER_ADMIN_PASS) {
        $_SESSION["is_admin"] = true;
        $_SESSION["user_name"] = "Master Admin";
        header("location: allusers.php"); // Or your main admin dashboard
        exit;
    }

    // 2. REGULAR USER LOGIN (FALLBACK)
    $loginQuery = "SELECT * FROM users WHERE user_email='$loginemail'";
    $loginResult = mysqli_query($connection, $loginQuery);

    if (mysqli_num_rows($loginResult) > 0) {
        $userdata = mysqli_fetch_assoc($loginResult);
        $encryptedpass = $userdata["user_pass"];

        if (password_verify($loginpass, $encryptedpass)) {
            $_SESSION["user_id"] = $userdata["user_id"];
            $_SESSION["user_name"] = $userdata["user_name"];
            $_SESSION["is_admin"] = false; // Regular user
            header("location: index.php?message=Logged in successfully!");
            exit;
        } else {
            header("location: login.php?error=Incorrect password!&messagetype=danger");
            exit;
        }
    } else {
           header("location: login.php?error=No user found with this email!&messagetype=danger");
           exit;
    }
}

include 'frontheader.php'; 
?>

<main class="auth-page-main">
    <div class="container">
        <div class="auth-form-container reveal">
            <div class="auth-header-integrated">
                <h2>Welcome Back</h2>
                <p>Sign in to your PinkBlossom account to continue your fragrance journey.</p>
            </div>

            <?php if(isset($_GET["message"]) && isset($_GET["messagetype"])) {?>
            <div class="alert alert-<?php echo $_GET["messagetype"]?> alert-dismissible fade show text-start" role="alert">
                <small><?php echo $_GET["message"]?></small>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php }?>

            <?php if(isset($_GET["error"]) && isset($_GET["messagetype"])) {?>
            <div class="alert alert-<?php echo $_GET["messagetype"]?> alert-dismissible fade show text-start" role="alert">
                <small><?php echo $_GET["error"]?></small>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php }?>
            
            <form action="" class="needs-validation auth-form-integrated" novalidate method="post">
                <div class="form-group reveal">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" placeholder="Enter your email" required name="email">
                    <div class="invalid-feedback">Please enter a valid email.</div>
                </div>
                
                <div class="form-group reveal">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" placeholder="Enter your password" required name="password">
                    <div class="invalid-feedback">Please enter your password.</div>
                </div>
                
                <div class="form-group">
                    <input type="submit" value="Sign In" name="loginbtn" class="auth-submit-btn">
                </div>
                
                <div class="auth-footer-integrated">
                    <p>New to PinkBlossom? <a href="registration.php">Create Account</a></p>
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