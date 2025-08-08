 <?php 

session_start();
  
  require_once 'classes/Customer.php';
  require_once "userguard.php";
  
   $cust=new Customer;
  $deets = $cust->get_customer($_SESSION['custonline']);

  $products = $cust->fetch_active_product();
  $shop=new Customer;
  $products=$shop->fetch_product();
  ?>
 

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="bootstrap/css/bootstrap.css" rel="stylesheet"> 
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@200;400;600;800&family=Poppins:wght@100;300;400;600;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Caprasimo&family=Nunito+Sans:ital,wght@0,200;1,200&family=Nunito:ital,wght@0,200;1,200&family=Poppins:ital,wght@0,200;1,200&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caprasimo&family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Playwrite+DK+Loopet:wght@100..400&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bubblegum+Sans&family=Caprasimo&family=Chewy&family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Pacifico&family=Playwrite+DK+Loopet:wght@100..400&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Wellfleet&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap" rel="stylesheet">
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <title>Fruitluu</title>
  <style>
  body {
      background-color: #ffff;
    }
    .navis{
       background-color:#198754;
       color:orange;
        font-family: "Wellfleet", sans-serif;
}
     
.play-text {
  font-family: "Wellfleet", sans-serif;
  font-weight: 600;
  font-style: normal;
  color:orange;

/* border-radius:700px;
background-color:rgba(0,128,0,0.7); */
}
    .offer, .fruits {
      color: white;
      font-family: 'Chewy', sans-serif;
       font-weight:900;
    }
.pick{
       font-family: 'Wellfleet', sans-serif;
       font-weight:900;
}
    img {
      max-width: 100%;
      height: auto;
    }
a{
       text-decoration:none;
       color:orange;
}
.cards {
  font-family: "Shadows Into Light", cursive;
  font-weight: 400;
  font-style: normal;
   background-color: #FFFF;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
       transition: transform 0.3s;
}
 .cards:hover {
       transform: translateY(-7px)
    }


.card {
  font-family: "Wellfleet", sans-serif;
  background-color: #FFFF;
      /* background-color: #FFFF;
      width: 350px;
      border-radius: 20px;
      color: green;
      padding: 20px;
      display: flex;
      align-items: center;
      justify-content: space-between; */
       /* padding: 20px; */
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
       transition: transform 0.3s;
    }
         .cards:hover {
       transform: translateY(-7px)
    }

    /* .cards-text h2 {
      font-size: 24px;
      margin-bottom: 10px;
    }

    .cards-text h4 {
      margin: 0;
      font-size: 14px;
      font-weight: normal;
    }

    .cards-text p {
      font-style: italic;
      font-size: 13px;
      margin-top: 5px;
    }

    .cards-img {
      max-width: 70%;
    }

    .cards-img img {
      width: 100%;
      border-radius: 10px;
    } */
               .hero-section {
      background-image: url('images/mangoshop.jpeg'); /* replace with actual team image path */
background-color:green;
      background-size: cover;
      background-position: center;
      height: 90vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
      padding: 2rem;
      position: relative;
       border-radius:100px;
               font-family: "Wellfleet", sans-serif;
       font-weight:900;
    }
    .hero-overlay {
      background-color: rgba(0, 0, 0, 0.6);
      padding: 3rem;
      border-radius: 20px;
    }
    .caption {
      font-size: 1.25rem;
      margin-top: 1rem;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark navis  fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand navis" href="fruitluu.php">Fruitluu</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active navis text-warning" href="fruitluu.php"><i class="fa fa-house"></i></a></li>
        <li class="nav-item"><a class="nav-link navis" href="shop.php"><i class="fa-brands fa-shopify"></i>Shop</a></li>

 
        
             
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle navis" data-bs-toggle="dropdown" href="#">More</a>
               
          <ul class="dropdown-menu">
            <li><a class="dropdown-item navis" href="fruitplan.php">My subscription</a></li>
            <li><a class="dropdown-item navis" href="Age_plan.html">Special Plan</a></li>
          </ul>
        </li>
      </ul>
      
            <a class="" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
  <i class="fa fa-cart-shopping me-3 "> <span class="badge text-bg-secondary" id="btn"></span></i>
</a>


    <h6 class="me-3">Hi! <?php echo $deets['cust_fname'];?></h6> 
      <a href="profile.php">
            
       <img src="images/profile1.jpg" alt="profile" class="rounded-circle p-2" style="width: 50px;" />
        <button type="button" class="btn btn-light" >
   <a href='showcart.php'>  <i class="fa fa-cart-shopping"></i></a></i> <span class="badge text-bg-secondary" ></span>
</button>
      </a>
          
      <form class="d-flex ms-3" action="process/process_search.php" method="post" >
        <input class="form-control me-2" type="search" name="query" placeholder="Search" />
        <button class="btn btn-light" type="submit">Search</button>
      </form>
    </div>
  </div>

  </nav>
  

  <div class="container mt-5 pt-5">
    <div class="row">
      <div class="col text-center">
        <h1 class="offer text-success">What we Offer <i class="fa fa-store"></i></h1>
        <!-- <img src="images/mangoshop.jpeg" alt="Offer Image" class="img-fluid mt-4" style="width:900px;height:600px"  /> -->
      </div>
    </div>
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
  
       <div class="row">
              <div class="col"> <section class="hero-section">
    <div class="hero-overlay">
        
      <h1 class="display-4 fw-bold">United by .<span style="color:orange">Fruit</span> Driven by Purpose.</h1>
      <p class="caption">Spreading wellness one fruit at a time.</p>
    </div>
  </section></div>
       </div>



    <div class="text-center mt-4">
      <div class="btn-group" role="group" aria-labelt"Basic checkbox toggle button group">
        <input type="checkbox" class="btn-check" id="sliced" autocomplete="off">
        <label class="btn btn-outline-info" for="sliced">Sliced</label>

        <input type="checkbox" class="btn-check" id="smoothie" autocomplete="off">
        <label class="btn btn-outline-primary" for="smoothie">Smoothie</label>

        <input type="checkbox" class="btn-check" id="whole" autocomplete="off">
        <label class="btn btn-outline-warning" for="whole">Whole</label>
      </div>
    </div>


    <h4 class="text-center my-5 text-success pick">Pick Fresh, Pick Health</h4>

   
   

<div class="product-list " style="display: flex; flex-wrap: wrap; gap: 20px;">
  <?php foreach ($products as $product): ?>
    <div class="product cards " data-id="<?php echo $product['product_id']; ?>" style="border: 1px solid #ddd; padding: 10px; width: 300px;">
      <img src="admin/uploads/<?php echo $product['product_pix']; ?>" alt="<?php echo $product['product_name']; ?>" width="150%" height="150" style="object-fit: cover;">
      <h4><?php echo $product['product_name']; ?></h4>
      <p>₦<?php echo number_format($product['product_price'], 2); ?></p>
      <h4><?php echo $product['product_desc']; ?></h4>
      
      
       <div class="col-md">
         <form action="process/process_cat.php" method="post">
    <input type="hidden" name="productname" value="<?php echo $product['product_name']; ?>">
    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
    <input type="number" name="quantity" value="1" min="1" class="form-control mb-2" style="width: 80px;">
    
    <button class="btn btn-success" name="btn" type="submit" onclick="cart()">Add to Cart</button>
</form>

            
        </div>
        
<div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 id="cartOffcanvasLabel">My Cart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <?php
        $carts = $cust->get_my_cart($_SESSION['custonline']);
        if (empty($carts)) {
            echo "<p>Your cart is empty.</p>";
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

                echo "<div class='d-flex align-items-center mb-3'>
                        <img src='$location' width='50' class='me-2'>
                        <div>
                            <div>$name</div>
                            <small>₦$amount x $quantity = ₦$subtotal</small>
                        </div>
                      </div>";
            }

            echo "<hr><h5>Total: ₦" . number_format($total, 2) . "</h5>";
        }
        ?>
    </div>
</div>

      <div class="quantity-controls" style="display:none;">
        <button class="decrease btn btn-warning">-</button>
        <span class="quantity">1</span>
        <button class="increase btn btn-primary">+</button>
      </div>
    </div>
  <?php endforeach; ?>
</div>

              
       </div>
         
<div class="offcanvas  offcanvas-start  " tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    
    <h5 class=" play-text offcanvas-title" id="offcanvasExampleLabel">My cart <i class="fa-duotone fa-solid fa-cart-shopping"></i></h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div>
    
           <span class="mt-5">
            <?php
        $carts = $cust->get_my_cart($_SESSION['custonline']);
        if (empty($carts)) {
            echo "<p>Your cart is empty.</p>";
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

                echo "<div class='d-flex align-items-center mb-3'>
                        <img src='$location' width='50' class='me-2'>
                        <div>
                            <div>$name</div>
                            <small>₦$amount x $quantity = ₦$subtotal</small>
                        </div>
                      </div>";
            }

            echo "<hr><h5>Total: ₦" . number_format($total, 2) . "</h5>";
            
   
           echo "<div class='row'><div class='col'>
        <a href='shop.php' class='btn btn-dark'>Continue Shopping</a>

        <a href='empty_cart.php' class='btn btn-dark mx-4'>Empty Cart</a>
        
        <a href='payment.php' class='btn btn-dark mx-4 mt-3'>Make Payment</a>
        
        </div></div>";
        }
        ?>
                  
              </span>
      <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="#">Action</a></li>
        <li><a class="dropdown-item" href="#">Another action</a></li>
        <li><a class="dropdown-item" href="#">Something else here</a></li>
      </ul>
    </div>
  </div>
</div>
         <?php require_once"partials/footer.php";?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>



    // Update cart count on page load using PHP session/cart data
    document.addEventListener("DOMContentLoaded", function() {
      var btn = document.getElementById('btn');
      <?php
        $cartCount = 0;
        if (isset($_SESSION['custonline'])) {
          $cartItems = $cust->get_my_cart($_SESSION['custonline']);
          foreach ($cartItems as $item) {
            $cartCount += $item['cart_quantity'];
          }
        }
      ?>
      btn.textContent = "<?php echo $cartCount; ?>";
    });
  
    // counter=1;
    // function cart(){
    //   btn.innerHTML=counter;
    //   counter++;
    // }
    // setTimeout(function(){
    //   prompt("Will you like to Subscribe for a healthy fruit package delivery ? Y-- yes")
    //   if(prompt=='Y'){
    //     alert("visit fruitplan.php")
    //   }
      

    // },3000);
  </script>
</body>
</html>