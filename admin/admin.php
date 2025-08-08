<?php

  session_start();
  require_once "classes/Admin.php";
  require_once "admin_guard.php";





  $try = new Admin;
  $deets = $try->fetch_admin_details($_SESSION['adminonline']);
 $products = $try->fetch_product();
 $customers = $try->fetch_all_customers();


$totalCustomers = $try->count_customers();

if($totalCustomers !== false){
   
} else {
    echo "Unable to fetch customer count.";
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <title>Admin Page</title>

 <!-- Bootstrap CSS -->
  <link href="../bootstrap/css/bootstrap.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Caprasimo&family=Nunito+Sans:ital,wght@0,200;1,200&family=Nunito:ital,wght@0,200;1,200&family=Poppins:ital,wght@0,200;1,200&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caprasimo&family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Playwrite+DK+Loopet:wght@100..400&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bubblegum+Sans&family=Caprasimo&family=Chewy&family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Pacifico&family=Playwrite+DK+Loopet:wght@100..400&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Wellfleet&display=swap" rel="stylesheet">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-1-circle-fill" viewBox="0 0 16 16">

  <style>

body{
       background-color:#D3D4D5;
}
    .carousel img {
      height: 500px;
      object-fit: cover;
    }

    img {
      max-width: 100%;
    }

    a {
      text-decoration: none;
      color: orange;
    }

    .navis {
      /* background-color:#19875; */
       color:orange;
 font-family: "Wellfleet", sans-serif;
  font-weight: 300;
border-top:0 solid transparent;


transition:border-top 0.9s ease;
       
       
    }
.navis:hover{
       border-top:2px solid orange;
       color:green;
}
  .cards-text {
      max-width: 50%;
    }

    .cards-text h2 {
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
  .play-text {
  font-family: "Wellfleet", sans-serif;
  font-weight: 600;
  font-style: normal;
  color:orange;

/* border-radius:700px;
background-color:rgba(0,128,0,0.7); */
}

    .cards-img {
      max-width: 70%;
    }

    .cards-img img {
      width: 100%;
      border-radius: 10px;
    }

  </style>
</head>
<body>
       
<div class="container">
       <div class="row mt-4">
              
       <div class="col mt-5"><div class="offcanvas offcanvas-start show text-bg-dark rounded mt-5" tabindex="-1" id="offcanvasDark" aria-labelledby="offcanvasDarkLabel">
  <div class="offcanvas-header mt-5">
        
    <!-- <h5 class="offcanvas-title play-text" id="offcanvasDarkLabel">Fruitluu</h5> -->
    <!-- <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvasDark" aria-label="Close"></button> -->
  </div>
  <div class="offcanvas-body">
    

       <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-house"></i> Home</a></p>
        
        
    
         <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-arrow-up-wide-short"></i> Order</a></p>
        
      
         Admin Panel
       
         <p><a href=''><i class="fa-solid fa-arrow-up-wide-short"> Orders</i></p>
         
         <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-user-group"></i> Customer</a></p>
   
         <p><a href='../shop.php'class="btn btn-outline-warning"><i class="fa-solid fa-store"></i> Shop</a></p>
      
          <p><a href=''class="btn btn-outline-warning"><i class="fa-regular fa-lemon"></i> Products</a></p>
        
         <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-gears"></i> Setting</a></p>
  </div>
<div>       
</div>

</div></div>
              
        <div class="col-9">  

                <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand navis" href="../fruitluu.php">Fruitluu</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active navis text-warning" href="fruitluu.html"><i class="fa fa-house"></i></a></li>
        <li class="nav-item"><a class="nav-link navis" href="shop.html"><i class="fa-brands fa-shopify"></i>Shop</a></li>
        <div><h2 class='play-text ms-5'>Welcome back <?php echo "<span>". $deets['admin_fname']. " ".$deets['admin_lname'] ."</span>";?> ! </h2></div>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle navis" data-bs-toggle="dropdown" href="#">More</a>
          
          <ul class="dropdown-menu">
            
            <li><a class="dropdown-item navis" href="fruitplan.html">My subscription</a></li>
            <li><a class="dropdown-item navis" href="Age_plan.html">Special Plan</a></li>
          </ul>
        </li>
      </ul>
      <a href="profile.html">
            
        <img src="images/profile1.jpg" alt="profile" class="rounded-circle p-2" style="width: 50px;" />
      </a>
            <a class="" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
  <i class="fa fa-cart-shopping"></i>
</a>
      <form class="d-flex ms-3">
        <!-- <input class="form-control me-2 rounded bg-secondary" type="search" placeholder="Search" /> -->
          <a href="logout.php" class="btn btn-light rounded text-info">Logout  <i class="fa-solid fa-arrow-right-to-bracket"></i></a>
        
      </form>
    </div>
  </div>
</nav>




       <div class="container">
              <div class="row d-flex justify-content-center mt-5  ms-1 g-1 p-2">
                     <div class="col   ">



  <div class="card" style="width: 18rem;">
  <div class="card-body">
          <p class=" "><b>Customer</b></p> 
   <img src="images/chat2.jpg" width="85" class=""/> 
    <h4><?php echo "Total Customers: " . $totalCustomers;?></h4>
   <p class="text-success"><b><i class="fa-solid fa-money-bill-trend-up"></i>+12.05% </b></p>  
    <a href="#" class="card-link">View Chart</a>

  </div>
</div>
</div>
                            
                          
                            <div class="col">
 <div class="card" style="width: 18rem;">
  <div class="card-body">
          <p class=" "><b>Last Year Earning</b></p> 
   <img src="images/chat2.jpg" width="85" class=""/> 
    <h2>$31,056</h2>
   <p class="text-success"><b><i class="fa-solid fa-caret-up"></i> +25.25%</b> </p>  
    <a href="#" class="card-link">View Chart</a>

  </div>
</div>
                             
                            </div> 
                           
                                     <div class="col ms-2">
                                         <div class="card" style="width: 18rem;">
  <div class="card-body">
          <p class=" "><b>Average Earnings</b></p> 
   <img src="images/chat1.jpg" width="100" class=""/> 
    <h2>$12,056</h2>
   <p class="text-danger"><b><i class="fa-solid fa-caret-down"></i> -12.25% </b></p>  
    <a href="#" class="card-link">View Chart</a>

  </div>
</div>
                          
                            </div>
                           

                  
                     </div>
                        
                  
                     </div>
       

       <!-- <div class="container mt-5 ">

<div class="card " >
  <div class="card-body"  >
         <div class="d-flex" >
               <p class=" mt-1"><b>Analysis <span class="text-danger"> <i class="fa-solid fa-caret-down"></i> -12.25% </span></b></p>  
                <input type="month" class="ms-5 rounded"/>
         </div>
          <div  class="d-flex">
   <img src="images/chat5.png" width="600" class=""/> 
                 
         <div class="ms-3"  >
               <b> Geo location</b> <input type="month" class="ms-5 rounded mb-3"/>
             <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d129349.56627499718!2d3.3430853021276294!3d6.535307360281574!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sbanaisland!5e0!3m2!1sen!2sng!4v1753031866036!5m2!1sen!2sng" width="200" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> 
                <div class="d-flex mt-2">
                <p><i class="fa-solid fa-location-dot"></i> Banana Island <br><span class="text-secondary ms-3">250 streets</span></p>
                       <p class="ms-5 mt-3"> <b>$17,678</b> <span class="badge text-bg-light text-success">+12%</span></p>
                       
                 </div>  
                 <div class="d-flex mt-2">
                <p><i class="fa-solid fa-location-dot"></i> Ikega isjjfw <br><span class="text-secondary ms-3">250 streets</span></p>
                       <p class="ms-5 mt-3"> <b>$10,000</b> <span class="badge text-bg-light text-danger">-25%</span></p>
                       
                 </div>  
                 <div class="d-flex mt-2">
                <p><i class="fa-solid fa-location-dot"></i> Ikeja <br><span class="text-secondary ms-3">250 streets</span></p>
                       <p class="ms-5 mt-3"> <b>$17,678</b> <span class="badge text-bg-light text-success">+12%</span></p>
                       
                 </div>  
         </div>
                 </div>
    <h2>$12,056</h2>
   <p class="text-danger"><b><i class="fa-solid fa-caret-down"></i> -12.25% </b></p>  
    <a href="#" class="card-link">View Chart</a>

  </div>
</div> -->
<?php
// <th>Phone</th>

if ($customers && count($customers) > 0) {
    echo "<table class='table table-bordered'>";
    echo "<thead><tr><th>Name</th><th>Email</th></tr></thead>";
    echo "<tbody>";
    foreach ($customers as $cust) {
        echo "<tr>";
        echo "<td>{$cust['cust_fname']}</td>";
        echo "<td>{$cust['cust_email']}</td>";
        // echo "<td>{$cust['cust_phone']}</td>";
        // echo "<td>{$cust['cust_date']}</td>";
        echo "</tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p>No customers found.</p>";
}
?>
<!-- 

<div class="input-group mb-3">
  <input type="text" class="form-control" aria-label="Text input with dropdown button">
  <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Dropdown</button>
  <ul class="dropdown-menu dropdown-menu-end">
    <li><a class="dropdown-item" href="#">Action</a></li>
    <li><a class="dropdown-item" href="#">Another action</a></li>
    <li><a class="dropdown-item" href="#">Something else here</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="#">Separated link</a></li>
  </ul>
</div> -->




      <div class="">  
             <div class="d-flex rounded text-bg-light mt-3 p-2" >
                    <p>Top Sales</p>
                    <div class="btn-group ms-5 text-end align-item-end justify-content-start">
  <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
    Dropdown
  </button>
  <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="#">Menu item</a></li>
    <li><a class="dropdown-item" href="#">Menu item</a></li>
    <li><a class="dropdown-item" href="#">Menu item</a></li>
  </ul>
</div>
             </div>
        <div class="card mb-4">
          <div class="card-header d-flex justify-content-between"> 
            <div>Registry</div>
            <div> <a href="addproduct.php" class="btn btn-success">Add New Product <i class="fa-solid fa-arrow-up-right-from-square"></i></a> <a href="addproduct.php" class="btn btn-success">Add New package <i class="fa-solid fa-arrow-up-right-from-square"></i></a></div> </div>
     
          <div class="card-body">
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
                  <th>product</th>
                  <th>Cost <i class="fa-solid fa-tag"></i></th>
                  <th>Product Image</th>
                  <th>Action <i class="fa-solid fa-location-arrow"></i></th>
                </tr>
              </thead>
              <tbody>
                <?php
                    if(empty($products)){
                        echo "<tr><td colspan='5'> No product has been added yet</td></tr>";
                    }else{ 
                         $counter = 1;     
                        foreach($products as $product){  
                                  
                ?>
                <tr>
                  <td><?php echo $counter;?></td>
                  <td><?php echo $product['product_name']?></td>
                  <td><?php echo number_format($product['product_price'])?></td>
                  <td><img src="uploads/<?php echo $product['product_pix'];?>" alt="" width="90"></td>
                  <!-- <form action="gift_delet2.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $product['product_id']?>">                                                                                                                <a href="product_delete.php?id=<?php echo $product["product_id"]?>"
                            <button>Delete</button>
                  </form> -->
                  <td><a href="product_delete.php?id=<?php echo $product["product_id"]?>" class="btn btn-sm btn-danger" onclick='return confirm("Do you really want to delete? ")'>Delete <i class="fa-solid fa-trash"></i></a> <a href="settings.php?id=<?php echo $product['product_id'] ?>" class="btn btn-sm btn-dark">Edit</a> <i class="fa-solid fa-pen-to-square"></i></a></td>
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

      

                           
                           
                           

                  
                     </div>
                     
                      <div class="col-6  d-flex bg bg-success  rounded">





                       
                           
                           

                  
                     </div>
              </div>
                          
                     </div>






</div>
              
              </div>

</div>




   




  
 


       
</body>