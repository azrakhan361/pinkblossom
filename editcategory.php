  <?php
  include("./includes/header.php");

  include("config.php");
  $idtobeupdated=$_GET["category_id"];

 $categorydata = mysqli_query($connection,"Select * from categories where category_id=$idtobeupdated");

 $categorydata = mysqli_fetch_assoc( $categorydata);
//update

 if (isset($_POST["btncategory"])) {

    $category_name = $_POST["category_name"];

    $res = mysqli_query(
        $connection,
        "UPDATE categories 
         SET category_name = '$category_name' 
         WHERE category_id = $idtobeupdated"
    );

    if ($res) {
        echo "<script>
            window.location.href = 'allcategories.php?error=Category updated successfully&messagetype=success';
        </script>";
    } else {
        echo "<script>
            window.location.href = 'allcategories.php?error=Error updating category&messagetype=danger';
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
            <label for="category_name">Category Name</label>
            <input type="text" class="form-control" id="category_name" name="category_name" required value="<?php 
            echo $categorydata["category_name"]
            ?>">
            <div class="invalid-feedback">
                Please enter a category name.
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3" name="btncategory" value="Updatecategory">Update Category</button>
    </form>
                                </div>
                            </div>
</div>


                             <?php
  include("./includes/footer.php")
  
  ?>