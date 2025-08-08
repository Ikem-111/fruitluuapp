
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
              
       <div class="col mt-4"><div class="offcanvas offcanvas-start show text-bg-dark rounded mt-5" tabindex="-1" id="offcanvasDark" aria-labelledby="offcanvasDarkLabel">
  <div class="offcanvas-header">
         <a class="navbar-brand navis play-text" href="fruitluu.html">Fruitluu <img src="images/icon.png" width='25px'/></a>
    <!-- <h5 class="offcanvas-title play-text" id="offcanvasDarkLabel">Fruitluu</h5> -->
    <!-- <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvasDark" aria-label="Close"></button> -->
  </div>
  <div class="offcanvas-body">
    <p>Place offcanvas content her.</p>

       <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-house"></i> Home</a></p>
        <p><a href='' class="btn btn-outline-warning"><i class="fa-brands fa-shopify"></i> Grocery</a></p>
         <p><a href='' class="btn btn-outline-warning"><i class="fa-solid fa-cart-shopping "></i> Cart</a></p>
    
         <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-arrow-up-wide-short"></i> Order</a></p>
         <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarProfileDropdown">
            <li><a class="dropdown-item btn btn-outline-warning" href="#">My Reservations</a></li>
            <li><a class="dropdown-item btn btn-outline-warning" href="#">Settings</a></li>
            <li><hr class="dropdown-divider" /></li>
            <li><a class="dropdown-item text-danger btn btn-outline-warning" href="logout.php">Logout</a></li>
          </ul>
         <p><a href=''class="btn btn-outline-warning"><i class="fa-brands fa-rocketchat btn btn-outline-warning"></i> Chat</a></p>
         Admin Panel
         <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-table-columns"></i> Dashboard</a></p>
         <p><a href=''><i class="fa-solid fa-arrow-up-wide-short"> Orders</i></p>
         
         <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-user-group"></i> Customer</a></p>
         <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-people-group"></i> Sellers</a></p>
         <p><a href='shop.php'class="btn btn-outline-warning"><i class="fa-solid fa-store"></i> Shop</a></p>
         <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-basket-shopping"></i> Grocery</a></p>
          <p><a href=''class="btn btn-outline-warning"><i class="fa-regular fa-lemon"></i> Products</a></p>
         <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-wallet"></i> wallet</a></p>
         <p><a href=''class="btn btn-outline-warning"><i class="fa-solid fa-gears"></i> Setting</a></p>
  </div>
<div>
<p>Admin Panel</p>
       
</div>
<p>home</p>

<p>orders</p>
</div></div>
              