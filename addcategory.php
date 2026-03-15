  <?php
  include("./includes/header.php");

  include("config.php");

  if(isset($_POST["btncategory"])){
    $category_name = $_POST["category_name"];
   $result = mysqli_query($connection, "INSERT INTO categories (category_name) VALUES ('$category_name')");
   if($result){
    echo "<script>
    window.location.href = 'allcategories.php?success=Category added successfully&messagetype=success';
    </script>";
    exit;
   }else{
    echo "<script>
    window.location.href = 'addcategory.php?error=Something went wrong&messagetype=danger';
    </script>";
    exit;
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
            <input type="text" class="form-control" id="category_name" name="category_name" required>
            <div class="invalid-feedback">
                Please enter a category name.
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3" name="btncategory">Add Category</button>
    </form>
                                </div>
                            </div>
</div>


                             <?php
  include("./includes/footer.php")
  
  ?>