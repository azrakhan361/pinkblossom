  <?php
  include("./includes/header.php");

  include("config.php");
  $idtobeupdated=$_GET["brand_id"];

$branddata = mysqli_query($connection,"SELECT * FROM brands WHERE brand_id=$idtobeupdated");
$branddata = mysqli_fetch_assoc($branddata);

//update

 if (isset($_POST["btnbrand"])) {

    $brand_name = $_POST["brand_name"];

    $res = mysqli_query(
        $connection,
        "UPDATE brands 
         SET brand_name = '$brand_name' 
         WHERE brand_id = $idtobeupdated"
    );

    if ($res) {
        echo "<script>
            window.location.href = 'allbrands.php?error=brand updated successfully&messagetype=success';
        </script>";
    } else {
        echo "<script>
            window.location.href = 'allbrands.php?error=Error updating category&messagetype=danger';
        </script>";
    }
}
  ?>


<div class="container-fluif">
      <!-- Default Card Example -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h1 class="h1 text-primary">Add New Category</h1>
                                </div>
                                <div class="card-body">
                                 <form method="post" class="needs-validation" novalidate>
        <div class="form-group mt-3">
            <label for="brand_name">Brand Name</label>
            <input type="text" class="form-control" id="brand_name" name="brand_name" required value="<?php 
            echo $branddata["brand_name"]
            ?>">
            <div class="invalid-feedback">
                Please enter a brand name.
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3" name="btnbrand" value="Updatecategory">Update Category</button>
    </form>
                                </div>
                            </div>
</div>


                             <?php
  include("./includes/footer.php")
  
  ?>