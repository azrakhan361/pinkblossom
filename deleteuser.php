<?php
include 'config.php';
$Idtobedeleted = $_GET['user_id'];
$res = mysqli_query($connection, "DELETE FROM users WHERE user_id = $Idtobedeleted");
if($res){
     echo "<script>
            window.location.href = 'allusers.php?error=User Deleted Successfully&messagetype=success';
        </script>";
}
else{
    echo "<script>
            window.location.href = 'adduser.php?error=Something went wrong!&messagetype=danger';
        </script>";
}

?>