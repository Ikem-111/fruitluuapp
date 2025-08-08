<?php
  session_start();
  require_once "classes/Admin.php";
  require_once "admin_guard.php";

  $try = new Admin;
  $deets = $try->fetch_admin_details($_SESSION['adminonline']);
  $products = $try->fetch_product();
  // print_r($products);
  // print_r($deets);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Fruitluu</title>
    <link href="admni/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
              
<?php
require_once "partials/sidebar.php";
?>

      <!-- Main Content -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h1 class="dashboard-title">Welcome Back <?php echo "<span>". $deets['admin_fname']. " ".$deets['admin_lname'] ."</span>";?> ! </h1>
          <a href="logout.php" class="btn btn-outline-success">Logout</a>
        </div>

        

        <!-- Gift Registry Table -->
        <div class="card mb-4">
          <div class="card-header d-flex justify-content-between"> 
            <div>Registry</div>
            <div> <a href="addproduct.php" class="btn btn-success">Add New Product</a></div> </div>
          <div class="card-body">
            <?php
              if(isset($_SESSION['adminerror'])){
                echo "<p class='alert alert-danger'>".$_SESSION['adminerror']."</p>";
                unset($_SESSION['adminerror']);
              }

               if(isset($_SESSION['adminsuccess'])){
                echo "<p class='alert alert-success'>".$_SESSION['adminsuccess']."</p>";
                unset($_SESSION['adminsuccess']);
              }

            ?>
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>S/N</th>
                  <th>Product</th>
                  <th>Cost</th>
                  <th><Picture></Picture></th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
 <?php
 
    if(empty($products)){
        echo "<tr><td colspan='5'> No product has been added yet</td></tr>";
    } else { 
        $counter = 1;     
        foreach($products as $product){  
?>
<tr>
  <td><?php echo $counter; ?></td>
  <td><?php echo $product['product_name']; ?></td>
  <td><?php echo number_format((float) $product['product_price'], 2); ?></td>
  <td><img src="uploads/<?php echo $product['product_pix']; ?>" alt="" width="150"></td>
  <td>
    <a href="product_delete.php?id=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-danger" onclick='return confirm("Do you really want to delete?")'>Delete</a>
    <a href="#" class="btn btn-sm btn-dark">Edit</a>
  </td>
</tr>
<?php
            $counter++;
        } 
    } 
?>

              </tbody>
            </table>
          </div>
        </div>

      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
