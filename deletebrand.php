<?php
include("config.php");

$idtobedeleted = (int)$_GET["brand_id"];

$res = mysqli_query(
    $connection,
    "DELETE FROM brands WHERE brand_id = $idtobedeleted"
);

if ($res) {
    echo "<script>
        window.location.href = 'allbrands.php?error=Brand deleted successfully&messagetype=success';
    </script>";
} else {
    echo "<script>
        window.location.href = 'allbrands.php?error=Error deleting brand&messagetype=danger';
    </script>";
}
?>
