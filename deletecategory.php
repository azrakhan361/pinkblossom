<?php
include("config.php");

$idtobedeleted = (int)$_GET["category_id"];

$res = mysqli_query($connection, "DELETE FROM categories WHERE category_id = $idtobedeleted");

if($res){
    echo "<script>
        window.location.href = 'allcategories.php?error=Category deleted successfully&messagetype=success';
    </script>";
} else {
    echo "<script>
        window.location.href = 'allcategories.php?error=Error deleting category&messagetype=danger';
    </script>";
}
?>
