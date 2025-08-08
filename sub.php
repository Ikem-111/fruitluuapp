<?php
  session_start();
  require_once "classes/Customer.php";
  require_once "userguard.php";

  $try = new Customer;
  $deets = $try->get_customer($_SESSION['custonline']);


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Fruitluu products</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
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
          <h4 class="dashboard-title"><?php echo "<span>". $deets['cust_fname'] . " </span>";?> shopping  <i class="fa-solid fa-cart-shopping"></i> </h4>
          
        </div>

        
<div class="container">
    <div class="row mt-5">
        <div class="col mt-5">
            
        </div>
        <div class="col mt-5">
            <form action="">
                <input type="text" name="address" id="" placeholder="Address" class="form-control"/>
            </form>
            <h3 class="mt-3">Weekly Subscription</h3>
            <h2>$5000</h2>
            <button class="btn btn-success">Check Out</button>
        </div>
    </div>
</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
