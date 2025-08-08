<?php
session_start();
require_once "userguard.php";
require_once "classes/Customer.php";

$cust = new Customer;
$deets = $cust->get_customer($_SESSION['custonline']);

$carts = $cust->get_my_cart($_SESSION['custonline']);

// echo "<pre>";
//     print_r($carts);
// echo "</pre>";
// var_dump($carts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://fontawesome.com/icons/cart-shopping?f=classic&s=solid">
</head>
<style>
  .name {
  font-family: "Shadows Into Light", cursive;
  font-weight: 600;
  font-style: normal;
}
</style>
<body>
    
</body>
</html>
 <div class="col- rounded bg-warning p-3">
      <?php
        if(isset($_SESSION['custerror'])){
          echo "<p class='alert alert-danger'>".$_SESSION['custerror']."</p>";
          unset($_SESSION['custerror']);
        }

         if(isset($_SESSION['custmessage'])){
          echo "<p class='alert alert-success'>".$_SESSION['custmessage']."</p>";
          unset($_SESSION['custmessage']);
         }
      ?>



<section id="story" class="row py-5 mt-5">
   <div class="col-md-10 offset-1">
     <h2 class="section-title text-start mb-3 name" ><?php echo $deets['cust_fname'];?>'s Cart <i class="fa-solid fa-cart-shopping"></i></h2>
    <?php
  $carts = $cust->get_my_cart($_SESSION['custonline']);

if(empty($carts)){
    echo "Your cart is empty.";
}



if(empty($carts)){
    echo "<p class='alert alert-danger'>Your Cart is empty</p>";
} else {
    $total = 0;
    foreach ($carts as $cart) {
        $pix = $cart['product_pix'];
        $location = "admin/uploads/$pix";
        $amount = $cart['product_price'];
        $name = $cart['product_name'];
        $quantity = $cart['cart_quantity'];
        $subtotal = $amount * $quantity;
        $total += $subtotal;

        echo "<div class='row mb-3'>
                <div class='col-md-2'>
                    <img src='$location' width='100'>
                </div>
                <div class='col-md-4'>$name</div>
                <div class='col-md-2'>₦$amount</div>
                <div class='col-md-2'>Qty: $quantity</div>
                <div class='col-md-2'>Subtotal: ₦$subtotal</div>
              </div>";
    }

    echo "<div class='row text-end'>
            <div class='col-md-12'><strong>TOTAL: ₦".number_format($total,2)."</strong></div>
          </div>";
           echo "<div class='row'><div class='col'>
        <a href='shop.php' class='btn btn-dark'>Continue Shopping</a>

        <a href='empty_cart.php' class='btn btn-dark mx-4'>Empty Cart</a>
        
        <a href='verify.php' class='btn btn-dark mx-4'>Make Payment</a>
        
        </div></div>";
    
}

    
    ?>



</div>
</section>
