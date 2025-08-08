<?php
  session_start();
  require_once "classes/Admin.php";
  require_once "admin_guard.php";

  $try = new Admin;
  $deets = $try->fetch_admin_details($_SESSION['adminonline']);

    //  <h1 class="dashboard-title">Welcome Back <?php echo "<span>". $deets['admin_fname']. " ".$deets['admin_lname'] ."</span>";?> ! </h1>
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Fruitluu products</title>
    <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      

      <!-- Main Content -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
     
          
        </div>

        

        <!-- Gift Registry Table -->
        <div class="card mb-4">
          <div class="card-header d-flex justify-content-between"> 
            <div>Add New Product</div>
            <div> <a href="products.php" class="btn btn-success">All Products</a></div> </div>
          <div class="card-body">

            <?php
               if(isset($_SESSION['adminerror'])){
                echo "<p class='alert alert-danger'>".$_SESSION['adminerror']."</p>";
                unset($_SESSION['adminerror']);
              }
            
            ?>
                <form action="process/process_product.php" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="productname">Product Name</label>
                        <input type="text" class="form-control" id="productname" name="productname">
                    </div>

                     <div class="mb-3">
                        <label for="cost">Cost</label>
                       <input type="number" name="cost" id="cost" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="text">Product Description</label> <br>
                       <textarea name="text" id="text"></textarea>
                    </div>

                     <div class="mb-3">
                        <label for="status">Status</label> <br>
                        <input type="radio" name="status" value="1" checked> Active
                        <input type="radio" name= "status" value="0"> Disabled
                    </div>
                   

                    <div class="mb-3">
                        <label for="cost">Picture</label>
                       <input type="file" name="picture" id="picture" class="form-control">
                    </div>

                    

                     <div class="mb-3 text-end">
                        <a href="products.php" class="btn btn-outline-dark mx-3">Cancel</a>
                        <button class="btn btn-dark mx-3" name="btn">Submit</button>
                    </div>
                </form>
          </div>
        </div>

      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
