<?php
include 'config.php';
$res = mysqli_query($connection, "DESC products");
while($row = mysqli_fetch_assoc($res)) {
    echo $row['Field'] . " (" . $row['Type'] . ")\n";
}
?>
