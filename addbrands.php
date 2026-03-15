  <?php
  include("./includes/header.php");

  include("config.php");

  if(isset($_POST["btnbrand"])){
    $Brandname = $_POST["Brandname"];
   $result = mysqli_query($connection, "INSERT INTO brands (brand_name) VALUES ('$Brandname')");
   if($result){
    echo "<script>
    window.location.href = 'allbrands.php?success=brand added successfully&messagetype=success';
    </script>";
    exit;
   }else{
    echo "<script>
    window.location.href = 'addbrands.php?error=Something went wrong&messagetype=danger';
    </script>";
    exit;
   }
  }
  ?>
  
<div class="container-fluif">
      <!-- Default Card Example -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h1 class="h1 text-primary">Add New Brand</h1>
                                </div>
                                <div class="card-body">
                                 <form method="post" class="needs-validation" novalidate>
        <div class="form-group mt-3">
            <label for="category_name">Brand Name</label>
            <input type="text" class="form-control" id="category_name" name="Brandname" required>
            <div class="invalid-feedback">
                Please enter a Brand name.
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3" name="btnbrand">Add Brand</button>
    </form>
                                </div>
                            </div>
</div>


                             <?php
  include("./includes/footer.php")
  
  ?>