<?php
session_start();

?>


<!DOCTYPE html>


<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <title>Fruitluu</title>

  <!-- Bootstrap CSS -->
  <link href="bootstrap/css/bootstrap.css" rel="stylesheet" />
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
       background-color:#FFFFFF;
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
      
       color:orange;
 font-family: "Wellfleet", sans-serif;
  font-weight: 300;
border-top:0 solid transparent;
backdrop-filter:blur(45px);


transition:border-top 0.9s ease;
       
       
    }
.navis:hover{
       border-top:2px solid orange;
       color:green;
}
.cats{
       background-color:white;
}
.cards {
      background-color: #d76459;
      width: 350px;
      border-radius: 20px;
      color: white;
      padding: 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
       transition: transform 0.3s;
    }
         .cards:hover {
       transform: translateY(-7px);
      border-top:2px solid orange;
    }
.serve{

       transition: transform 0.3s;
}
.serve:hover{
       transform: translateY(-7px)
}
.lower_card{
       background-color:white;
       color:black;
}
    .cards-text {
      /* max-width: 50%; */
    }

    .cards-text h2 {
      font-size: 24px;
      /* margin-bottom: 10px; */
    }

    .cards-text h4 {
      margin: 0;
      font-size: 14px;
      font-weight: normal;
    }

    .cards-text p {
      font-style: italic;
      font-size: 13px;
      /* margin-top: 5px; */
    }

    .cards-img {
      max-width: 70%;
    }

    .cards-img img {
      width: 100%;
      border-radius: 10px;
    }
.elements{
  font-family: "Wellfleet", sans-serif;
  font-weight: 300;
       
}
.reason{
       font-family: "Wellfleet", sans-serif;
  font-weight: 300;
       
}
.grow{
  font-family: "Wellfleet", sans-serif;
  font-weight: 300;
  font-style: normal;     
}      
       .play-text {
  font-family: "Wellfleet", sans-serif;
  font-weight: 600;
  font-style: normal;
  color:orange;

/* border-radius:700px;
background-color:rgba(0,128,0,0.7); */
}
.cat1{
          transition: transform 0.3s;
       
}         
.cat1:hover{
      
      
        transform: translateY(-7px)
       
}
.pics{
       transition: transform 0.3s; 
}
.pics:hover{
       
        transform: translateY(-7px)
}

    .description,
    .categories,
    .planner,
     {
      font-family: "Wellfleet", sans-serif;
       font-weight:900;
           
    }

.customer{
       
       border-radius:50px;
}


    /* .play-text {
      font-weight: 900;
      font-style: italic;
    } */

    .planner {
      font-weight: 600;
      font-style: italic;
      
    }

    .header {
      background-color:#84B034;
    }

    .banana {
     background-color:#84B034;
    }

    .footer {
      background-color: white;
    }

    /* iframe {
      width: 100%;
      height: 100%;
      border: 0;
    } */

    .card-img-top {
      height: 180px;
      object-fit: cover;
    }



      .navbar-brand img {
        width: 40px;
      }

      .banana .col {
        padding: 20px;
      }
    

         .carousel-container {
  max-width: 800px;
  margin: auto;
  padding: 40px 20px;
  background: #0b0f17;
  color: white;
  text-align: center;
  position: relative;
}

.carousel {
  position: relative;
  overflow: hidden;
}

.carousel-track {
  display: flex;
  transition: transform 0.5s ease-in-out;
}

.carousel-item {
  min-width: 100%;
  box-sizing: border-box;
  padding: 20px;
  background: white;
  color: black;
  border-radius: 10px;
  text-align: center;
}

.carousel-item img {
  width: 100%;
  max-height: 300px;
  object-fit: cover;
  border-radius: 8px;
}

.carousel-button {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(0, 0, 0, 0.5);
  border: none;
  font-size: 2rem;
  color: white;
  padding: 10px;
  border-radius: 50%;
  cursor: pointer;
}

.carousel-button.prev { left: 10px; }
.carousel-button.next { right: 10px; }
.wegrow{
       /* background-color:#FCD160; */
}
.serve-text{
      font-family: "Wellfleet", sans-serif;
}
.getstarted{
        font-family: "Wellfleet", sans-serif;
       font-weight:900;

       
}
.shopping:hover{
       background-color:green;
       color:orange;
}

  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark  fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand navis" href="fruitluu.php">Fruitluu <img src="images/icon.png"/></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active navis text-warning" href="fruitluu.html"><i class="fa fa-house"></i></a></li>
        <li class="nav-item"><a class="nav-link navis" href="shop.php"><i class="fa-brands fa-shopify"></i>Shop</a></li>

 
        
             
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle navis" data-bs-toggle="dropdown" href="#">More</a>
               
          <ul class="dropdown-menu">
            <li><a class="dropdown-item navis" href="fruitplan.php">My subscription</a></li>
            <li><a class="dropdown-item navis" href="Age_plan.php">Special Plan</a></li>
            <li><a class="dropdown-item navis" href="Ourmission.php">Our Mission</a></li>
          </ul>
        </li>
      </ul>
      
   
      <a href="profile.php">
            
        <img src="images/profile1.jpg" alt="profile" class="rounded-circle p-2" style="width: 50px;" />
      </a>
           <a href='showcart.php'>  <i class="fa fa-cart-shopping"></i></a>



      <form class="d-flex ms-3">
        <input  class="form-control me-2" type="search" placeholder="Search" />
        <button class="btn btn-light" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

<!-- Header -->
<div class="container-fluid pt-5 ">
  <div class="row header align-items-center justify-content-center">
    <div class="col-md-6 p-5  ">
 <p class="pics"><img src="images/peachban3.png" class="pics" alt="peach" /></p> 
           
            
    </div>
     <div class="col-md-6 text-center ">
       <h1 class="play-text text-warning text-center  border-start border-bottom" >Loved By Dieticians,<br><span style="color:white">No Matter Your Age!” </span></h1>
      <p class="categories text-black text-center">📌 The best way to stay healthy<br>Add more fresh fruit daily for real, wholesome nutrition!  </p> <i class="bi bi-1-circle-fill"></i>
    
      <button type="button" class="btn btn-success btn-lg play-text" >
 <a href="shop.php">Start Shopping</a> <i class="fa-solid fa-cart-arrow-down"></i> 
</button>
        <button class="border btn btn-outline-success btn-lg play-text"><a href="#how-to-get-started">How to Order</a></button>
       
         <h2 class="visually-hidden">Title for screen readers</h2>
<a class="visually-hidden-focusable" href="#content">Skip to main content</a>
<div class="visually-hidden-focusable">A container with a <a href="#">focusable element</a>.</div>
  
          </div>
       
       </div>
       
<div class="mt-2 mb-5  text-dark elements text-center cat1 border-bottom"><h3>Categories <img src="images/application.png" width="20"class="pics"/></h3> </div>
<div class="container mt-2">
       <div class="row d-flex">
              <div class="col">
                     <div class="cards bg-light">
  <div class="cards-text  bg-light text-dark play-text">
    <h2>Weekly Box</h2>
    <h4>Weekly Box</h4>
    <p>D’Arbo from Austria made with Sorbitol.</p>
  </div>
  <div class="cards-img">
    <img src="images/fruitbox.png" alt="Xanh Juice" width="400px"class="pics"/>
  </div>
</div>
                     
              </div>
              <div class="col">
                     <div class="cards bg-light">
  <div class="cards-text bg-light text-dark play-text">
    <h2>Snack Package</h2>

    <p>Snack it anytime ,any where!</p>
  </div>
  <div class="cards-img">
    <img src="images/snackpack2.png" alt="Xanh Juice"class="pics"/>
  </div>
</div>
              </div>
              <div class="col">
                     <div class="cards bg-light" >
  <div class="cards-text text-dark play-text ">
    <h2>DISCOUNT 20%</h2>
    <h4>LOW SUGAR RASPBERRY JAM</h4>
    <p>D’Arbo from Austria made with Sorbitol.</p>
  </div>
  <div class="cards-img">
    <img src="images/snackpack1.png" alt="Xanh Juice"class="pics"/>
  </div>
</div>
                     
                       <button class="border btn btn-success btn-lg play-text text-center mt-5">and more..</button>
              </div>
              
       </div>
      
</div>
       
       
  <!-- Categories -->

<div class="wegrow mt-4">
<div class="container wegrow">
       <div class="row">
              <div class="col text-center mt-5 grow border-bottom"><h5>WE GROW BEST FRUITS</h5></div>
       </div>
       <div class="row">
              <!-- <div class="col-4 mt-5"><h6><h1>🌱</h1> Naturally Grown, No Compromise
Idea: Emphasize organic farming practices, chemical-free cultivation, and eco-friendly methods.
Message:

"Our fruits are grown with care—no harmful chemicals, just sunlight, soil, and love. 100% natural, 100% delicious."<br><br><h1>🍎</h1> Freshness You Can Taste
Idea: Highlight harvest-to-home speed, cold-chain logistics, or same-day picking and packing.
Message:

"From tree to table, our fruits are picked at peak ripeness and delivered fresh, preserving flavor and nutrients."</h6></div> -->
               <div class="col-4 text-center  "><img src="images/fruitset.jpg"/></div>    
                <div class="col-4  mt-5"><h6><h1 class="play-text">Why Fruitluu!</h1> Quality You Can Trust
Idea: Focus on certifications, quality control, and fruit selection standards.
Message:
</div> 
       </div>
</div>
</div>
<div class="container">
        <div class="row">
           <div class="col text-center mt-3 getstarted border-bottom" id="how-to-get-started"><h1>How to get Started</h1></div>
    </div>   
</div>
 <!-- <section id="how-to-get-started"> -->

  <div class="container">
         <!-- <section id="how-to-get-started"> -->
              <div class="row d-flex mt-5 serve-text  ">
                     
                      <div class="col " >
                            
                                 <div class="col  text-center"><h1><i class="fa-solid fa-circle-check"></i></h1> </div>
                             <div class="col  text-center"><img class="serve" src="images/served.png" width="120"class="pics"/></div>
                             
                            <div class="col  text-center"><h6>Choose how you want<br> your Delivery</h6></div>
                            
                     </div>
                    
                      <div class="col  text-center">
                               <div class="col  text-center"> <h1><i class="fa-solid fa-circle-check"></i></h1></div>
                             <div class="col mt-1 text-center"><img class="serve" src="images/week.png" width="100" class="pics"/></div>
                            <div class="col mt-1"><h6 class="text-center">Choose your weekly<br> box </h6></div>
                            
                     </div>

                    
                     <div class="col ">
                            <div class="col  text-center">  <h1><i class="fa-solid fa-circle-check"></i></h1></div>
                            
                            <div class="col mt-1 text-center"><img class="serve" src="images/car.png" width="100" class="pics"/></div>
                             
                            <h6 class="text-center">Get your ethical food<br> delivery dropped to<br> your door</h6>
                            
                     </div>
                     
              
                             
                     <div class="row">    
              <div class="col  text-center"><button type="button" class="btn btn-success play-text" data-bs-toggle="modal" data-bs-target="#authModal">
  Start Shopping <i class="fa-solid fa-cart-arrow-down"></i> 
</button></div>
                     </div>
       </div>    
         

<div class="container">
<div class="row me-3 ms-3 g-4 p-5">
  <div class="col-md-12 d-flex justify-content-center">

    <div class="card me-3 customer" style="width: 25rem;">
      <img src="images/school.jpg" class="card-img-top" style="height: 80%; object-fit: cover;" alt="...">
      <div class="card-body">
        <!-- <h5 class="card-title">Card title</h5> -->
     
        <a href="#" class="btn btn-outline-warning reason">Give your kids the right Vitamins</a>
      </div>
    </div>

    <div class="card me-3 customer" style="width: 25rem;height:35rem; ">
      <img src="images/work.jpg"  style="height: 80%; object-fit: cover;" alt="..."class="pics"/>
      <div class="card-body">
        <!-- <h5 class="">Card title</h5> -->
        
        <a href="#" class="btn btn-outline-warning reason">Enjoy at your work Space and more..</a>
      </div>
    </div>

    <div class="card customer" style="width: 25rem; ">
      <img src="images/familypackage1.png" class="card-img-top" style="height: 80%;object-fit: cover; " alt="...">
      <div class="card-body">
       <!-- <h5 class="">Card title</h5> -->
        <a href="#" class="btn btn-outline-warning reason">Have a Blissful moment with family </a>
      </div>
    </div>

  </div>
</div>

</div>
                                          
       <div class="container">
       <div class="row d-flex justify-content-center me-3 ms-3 g-4 p-5">
       <div class="col justify-content-center">
       <div class="cards lower_card">
        <div class="cards-text">
                                      
       <h4><b>PEACH</b></h4>
                                     
                                      
       </div>
                                                                       
<div class="cards-img">
<img src="images/peach.jpg" alt="Xanh Juice" width="400px">
<button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal2">
                                     <h6>Shop now</h6></button>
                                     </div>
                                   </div>
                                                     
                     </div>
                                                              <div class="col">
       <div class="cards lower_card">
        <div class="cards-text">
                               
       <h4><b>RED APPLE</b></h4>
                               
       </div>
       <div class="cards-img">
       <img src="images/app1.jpg" alt="Xanh Juice" width="400px">
       <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal2">
                                     <h6>Shop now</h6></button>
                              </div>
                            </div>
                                              
                                                 </div>
       <div class="col">
       <div class="cards lower_card">
       <div class="cards-text">
                              
       <h4><b>PAPAYA</b></h4>
                               
        </div>
       <div class="cards-img">
       <img src="images/papayap1.png" alt="Xanh Juice" width="400px">
       <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                     <h6>Shop now</h6></button>    
                              </div>
                            </div>
                                              
                                                 </div>
                                          </div>
              
       </div>
       

       <div class="container mt-5">
  <div class="row d-flex g-4 p-5">
  <div class="col">
  <div class="cards lower_card">
  <div class="cards-text">
 
    <h4><b>CUCUMBER</b></h4>
   

  </div>
  <div class="cards-img">
    <img src="images/cucumberp.png" alt="Xanh Juice" width="200px"> 
     <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal3">
       <h6>Shop now</h6></button>    
  </div>
                                    
                                    
</div>
                  
                     </div>
                                  <div class="col">
                             <div class="cards lower_card">
  <div class="cards-text">
    
    <h4><b>AVOCADO PEAR</b></h4>
         
  </div>
  <div class="cards-img">
    <img src="images/avonew.png" alt="Xanh Juice" width="100px">
         <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal1">
  <h6>Shop now</h6>
</button>
  </div>
</div>
                  
                     </div>
                                  <div class="col">
                             <div class="cards lower_card">
  <div class="cards-text">
   
    <h4><b>WATER MELON</b></h4>
   <!-- <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
  <p>Shop now</p>
</button> -->
  </div>
  <div class="cards-img">
    <img src="images/wholewatermelonbg.png" alt="Xanh Juice" width="400px" id="apple"/>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                     <h6>Shop now</h6></button>     
  </div>
</div>
                  
                     </div>
              </div>
                          
                     </div>
              

       
    

<div class="container-fluid pt-5 mb-5">
  <div class="row header align-items-center justify-content-center">
    <div class="col-md-6 p-5 ">
  <img src="images/delivergee.jpeg" class="" alt="delivery "width="300" height="400"/>
           
            
    </div>
     <div class="col-md-6 ">
       <h1 class="play-text text-warning text-center" >How does fruitluu work?</h1>
      <div> 
       <ul class=" text-dark">
            
              <li>Order online or on our app</li>
               <li>£12 minimum order + £3.50 delivery charge</li>
               <li>We deliver to each area on the same day every week.<br> Use our<a href="#">postcode checker to check </a> your delivery day</li>
               <li>No commitment – change, skip or cancel your order by midnight two days before</li>
               <li>We’ll leave your order in a safe place when you’re out</li>
              <li>Award-winning customer care</li>
       </ul>
             </div>
      <p class="categories text-black text-center">📌 The best way to stay healthy<br>Add more fresh fruit daily for real, wholesome nutrition! <i class="bi bi-1-circle-fill"></i> </p>
    </div>
  
 
          </div>
       </div>

  <!-- Popular Fruits -->
  <div class="row mt-5 cats">
    <div class="col cats">
      <h2 class="categories play-text">Popular Fruits</h2>        
           
    </div>
  </div>
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3 mt-2">
    <div class="col">
      <div class="card h-100">
        <img src="images/melon.jpg" class="card-img-top" alt="melon" />
        <div class="card-body">
          <h5 class="card-title"> <!-- Button trigger modal -->
<button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal3">
  Shop now
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal3" tabindex="-1" aria-labelledby="exampleModal3Label" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModal3Label">Water Melon</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <img src="images/melon.jpg" alt="water-melon" width="300px"/>
       <p class="font-family:'poppins';">🍉 Watermelon
Cool, crisp, and irresistibly juicy, watermelon is the ultimate thirst-quencher. Packed with water, vitamin C, and antioxidants </p>
              <div class="row fruits">
      <div class="col-md-3 col-6">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="Washed" id="washed1" />
          <label class="form-check-label" for="washed1">Washed</label>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="Cut" id="cut1" />
          <label class="form-check-label" for="cut1">Cut</label>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="Frozen" id="frozen1" />
          <label class="form-check-label" for="frozen1">Frozen</label>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="Chilled" id="chilled1" />
          <label class="form-check-label" for="chilled1">Chilled</label>
        </div>
      </div>
    </div>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-success btn-lg play-text" data-bs-toggle="modal" data-bs-target="#authModal">
  Add to Cart  
</button>
        <button type="button" class="btn btn-primary"><a href="shop.html">Shop</a></button>
      </div>
    </div>
  </div>
</div>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card h-100">
        <img src="images/wholeapple.png" class="card-img-top" alt="peach" />
        <div class="card-body">
          <h5 class="card-title">  <!-- Button trigger modal -->
<button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal2">
  Shop now
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModal2Label" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModal2Label">Peach</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <img src="images/peach.jpg"id="peach"/>
             <p>🍎Apples offer a wide array of health benefits due to their rich content of vitamins, minerals, fiber, and antioxidants.   <a href="https://www.healthline.com/nutrition/peach-fruit-benefits">read more..</a><!--<br> support immunity, and refresh you with every bite.--> </p>
             <p style="font-family:cursive;" class="mt-2 bg bg-warning p-3 m-3">lets know how you want your Delivery</p>
             <div class="text-center mb-4">
      <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
        <input type="checkbox" class="btn-check" id="sliced" autocomplete="off">
        <label class="btn btn-outline-info" for="sliced" >Sliced</label>

        <input type="checkbox" class="btn-check" id="smoothie" autocomplete="off">
        <label class="btn btn-outline-primary" for="smoothie" onclick="
               document.getElementById('peach').src='images/applesmud.png'
               
               ">Smoothie</label>

        <input type="checkbox" class="btn-check" id="whole" autocomplete="off">
        <label class="btn btn-outline-warning" for="whole" onclick="
               document.getElementById('peach').src='images/wholeapple.png'
               
               ">Whole</label>
             <!-- 
       <input type="checkbox" class="btn-check" id="Washed" autocomplete="off">
        <label class="btn btn-outline-dark" for="Washed">Washed</label>
      </div> -->
    </div>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-success btn-lg play-text" data-bs-toggle="modal" data-bs-target="#authModal">
  Add to Cart  
</button>
        <button type="button" class="btn btn-primary"><a href="shop.html">Shop</a></button>
      </div>
    </div>
  </div>
</div>  </h5>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card h-100">
        <img src="images/avonew.png" class="card-img-top" alt="avocado" />
        <div class="card-body">
          <h5 class="card-title"> <!-- Button trigger modal -->
<button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal1">
  Shop now
</button>
<!-- Modal -->
<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModal1Label" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModal1Label">Avocado Pear</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
             <img src="images/wholeavocado.png" alt="avocado" id="avocado"/>
       <p class="mt-3">🥑 Avocado Pear
Avocado pear is a creamy, nutrient-rich fruit known for its buttery texture and mild flavor.<a href="https://www.medicalnewstoday.com/articles/270406">read more..</a> <!--Packed with healthy fats, fiber, and essential vitamins like E, K, and B6, it supports heart health and keeps you full longer-->.</p>
                 <p style="font-family:cursive;" class="mt-2 bg bg-warning p-3 m-3">lets know how you want your Delivery</p>
             <div class="text-center mb-4">
      <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
        <input type="checkbox" class="btn-check" id="sliced" autocomplete="off">
        <label class="btn btn-outline-info" for="sliced"onclick="
               document.getElementById('avocado').src='images/avocadoslice.png'
               
               ">Sliced</label>

        <input type="checkbox" class="btn-check" id="smoothie" autocomplete="off">
        <label class="btn btn-outline-primary" for="smoothie"onclick="
               document.getElementById('avocado').src='images/avocadosmud.png'
               
               " >Smoothie</label>

        <input type="checkbox" class="btn-check" id="whole" autocomplete="off">
        <label class="btn btn-outline-warning" for="whole" onclick="
               document.getElementById('avocado').src='images/wholeavocado.png'
               
               ">Whole</label>
             
       <!-- <input type="checkbox" class="btn-check" id="Washed" autocomplete="off">
        <label class="btn btn-outline-dark" for="Washed">Washed</label> -->
      </div>
    </div>
             
        ...
      </div>
      <div class="modal-footer">
       <form action="process/process_cat.php" method="post">
                <input type="hidden" name="productname" value="<?php echo $g['product_name'];?>">
                <input type="hidden" name="product_id" value="<?php echo $g['product_id'];?>">
                <button class="btn btn-danger" name="btn" type="submit">Add to Cart</button>
            </form>
        <button type="button" class="btn btn-primary"><a href="shop.html">Shop</a></button>
      </div>
    </div>
  </div>
</div></h5>
        </div>
      </div>
    </div>
    <div class="col">
      
        <div class="card h-100 w-100">
          <img src="images/wholewatermelon.jpg" class="card-img-top" alt="apple" />
          <div class="card-body">
            <h5 class="card-title">            <!-- Button trigger modal -->
<button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
  shop now
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Apple</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
             <img src="images/wholewatermelonbg.png" class="rounded float-start" alt="..." id="apples"/>
             <p class="mt-5">🍉 Watermelon Cool, crisp, and irresistibly juicy, watermelon is the ultimate thirst-quencher. Packed with water, vitamin C, and antioxidants
</p>
                 <p style="font-family:cursive;" class="mt-2 bg bg-warning p-3 m-3">lets know how you want your Delivery</p>
             <div class="text-center mb-4">
      <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
        <input type="checkbox" class="btn-check" id="sliced" autocomplete="off">
        <label class="btn btn-outline-info" for="sliced" onclick="
               document.getElementById('apples').src='images/melonslice.png'
               
               ">Sliced</label>

        <input type="checkbox" class="btn-check" id="smoothie" autocomplete="off">
        <label class="btn btn-outline-primary" for="smoothie"onclick="
               document.getElementById('apples').src='images/watermelonsmud.jpg'
               
               ">Smoothie</label>

        <input type="checkbox" class="btn-check" id="whole" autocomplete="off">
        <label class="btn btn-outline-warning" for="whole" onclick="
               document.getElementById('apples').src='images/wholewatermelonbg.png'
               
               ">Whole</label>
             <!-- 
       <input type="checkbox" class="btn-check" id="Washed" autocomplete="off">
        <label class="btn btn-outline-dark" for="Washed" >Washed</label> -->
      </div>
    </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="carts"  onclick=" document.getElementById('carts').innerHTML='- 1 +';">Add to cart </button>
        <button type="button" class="btn btn-primary"><a href="shop.html">Shop</a></button>
             
      </div>
    </div>
  </div>
</div><img src="images/love.png" width="20px" /></h5>
          </div>
        </div>

    </div>
  </div>

  <!-- Planner -->
 

  <!-- Juice Section -->
  

<!-- 
       FAQS -->
         
         
         <div class="row mt-5">
                <div class="col">
                       
                     <h2 class="play-text">FAQS  <i class="fa-solid fa-file-circle-question"></i> </h2>
                </div>
  </div>


         

      <div class="container">
             <div class="row">
                    
                    <div class="col">
                           <div class="accordion" id="accordionPanelsStayOpenExample">
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="play-text accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
         What is Fruitluu?
      </button>
    </h2>
    <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show">
      <div class="accordion-body">
        <strong>Fruitluu is a fresh fruit delivery service that brings clean, pre-cut, and ready-to-eat fruits straight to your doorstep. We make healthy eating easy, fast, and convenient.</strong>


      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="play-text accordion-button collapsed"  type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo ">
         How does the service work?
      </button>
    </h2>
    <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse">
      <div class="accordion-body">
        <strong>Simply place your order through our website or mobile platform. We prepare your fruits hygienically—washed, sliced, and either chilled or frozen—and deliver them to your location at your preferred time.</strong>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="play-text accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseThree" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
        What kind of fruits do you offer?
      </button>
    </h2>
    <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse">
      <div class="accordion-body">
        <strong>We offer a wide range of fresh, seasonal fruits including watermelon, pineapple, papaya, mango, apples, grapes, oranges, and more. We also provide custom fruit blends for smoothies and juicing.</strong>
      </div>
    </div>
  </div>
                                   <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="play-text accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapsefour" aria-expanded="false" aria-controls="panelsStayOpen-collapsefour">
        Are the fruits really pre-cut and ready to eat?
      </button>
    </h2>
    <div id="panelsStayOpen-collapsefour" class="accordion-collapse collapse">
      <div class="accordion-body">
        <strong>Yes! All fruits are carefully cleaned, sliced, and packaged in food-safe containers. They're ready for snacking, juicing, blending, or adding to your meals.</strong>
      </div>
    </div>
  </div>
                                   <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="play-text accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapsefive" aria-expanded="false" aria-controls="panelsStayOpen-collapsefive">
        How fresh are the fruits?
      </button>
    </h2>
    <div id="panelsStayOpen-collapsefive" class="accordion-collapse collapse">
      <div class="accordion-body">
        <strong>We source fruits daily from trusted suppliers and handle them using cold-chain processes to preserve their freshness. Orders are delivered the same day or within 24 hours of processing.</strong>
      </div>
    </div>
  </div>
                                   <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="play-text accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapsesix" aria-expanded="false" aria-controls="panelsStayOpen-collapsesix">
        Is there a subscription option?
      </button>
    </h2>
    <div id="panelsStayOpen-collapsesix" class="accordion-collapse collapse">
      <div class="accordion-body">
        <strong>Yes, you can subscribe to weekly or monthly fruit delivery plans. This is perfect for busy individuals, offices, gyms, and health-conscious families.</strong>
      </div>
    </div>
  </div>
</div>
                    </div>
             </div>
      </div>
</div>

  <!-- Partners -->
 

<?php
require_once"partials/footer.php";

?>
<div class="offcanvas  offcanvas-start  " tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class=" play-text offcanvas-title" id="offcanvasExampleLabel">My cart <i class="fa-duotone fa-solid fa-cart-shopping"></i></h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div>
      Some text as placeholder. In real life you can have the elements you have chosen. Like, text, images, lists, etc.
    </div>
    <div class="dropdown mt-3">
      <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
        Dropdown button
      </button>
           <span class="mt-5">
           <h3 class="text-center mt-5 ">
                  Your cart is empty!
                  <section id="story" class="row py-5 mt-5">
   <div class="col-md-10 offset-1">
     <h2 class="section-title text-start">Welcome <?php echo $deets['cust_fname'];?>!</h2>
    <?php
    if(empty($carts)){
        echo "<p class='alert alert-danger'>Your Cart is empty <a href='user_gift.php'>View Registry</a></p>";

    }else{
        $total = 0;
        foreach ($carts as $cart) {
            $pix = $cart['product_pix'];
            $location = "uploads/$pix";
            $amount = $cart['product_price'];
            $name = $cart['product_name'];
            $total = $total + $amount; 

           echo "<div class='row'>
                    <div class='col-md'>
                        <img src='$location' width='150'>
                    </div>
                    <div class='col-md'>$name</div>
                    <div class='col-md'>$amount</div>
           </div>";
        }
        echo "<div class='row text-end'>
            <div class='col-md-9'> TOTAL: ".number_format($total,2)."</div>
        </div>";
        echo "<div class='row'><div class='col'>
        <a href='user_gift.php' class='btn btn-dark'>Continue Shopping</a>

        <a href='empty_cart.php' class='btn btn-dark mx-4'>Empty Cart</a>
        
        <a href='payment.php' class='btn btn-dark mx-4'>Make Payment</a>
        
        </div></div>";
    }
    
    
    ?>



</div>
</section>

                  <i class="fa fa-cart-shopping"></i>
           </h3>
                  
              </span>
      <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="#">Action</a></li>
        <li><a class="dropdown-item" href="#">Another action</a></li>
        <li><a class="dropdown-item" href="#">Something else here</a></li>
      </ul>
    </div>
  </div>
</div>
     

     
      
  






<div class="collapse" id="collapseExample">
  <div class="card card-body">
    Some placeholder content for the collapse component. This panel is hidden by default but revealed when the user activates the relevant trigger.
  </div>
</div>




<!-- Button trigger modal -->
<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
  Launch static backdrop modal
</button> -->

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
           <!-- modal body start -->
      <div class="modal-body">
        .. <h1 class="modal-title fs-5" id="exampleModalLabel">PAPAYA</h1>
      </div>
      <div class="modal-body">
             <img src="images/papayawhole.png" class="rounded float-start" alt="..." id="papaya"style="background-color:orange;"/>
             <button type="button" class="btn btn-light position-relative">
  $5.00
  <span class="position-absolute top-0 start-100 translate-middle p-2 bg-danger border border-light rounded-circle">
    <span class="visually-hidden">New alerts</span>
  </span>
</button>
             <p class="mt-1"> Papaya, or Carica papaya, is a tropical fruit known for its sweet, fleshy, and slightly musky taste. 
</p>
                 <p style="font-family:cursive;" class="mt-2 bg bg-warning p-3 m-3">lets know how you want your Delivery</p>
              <div class="text-center mb-4">
         <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
  <input type="checkbox" class="btn-check" id="btncheck1" autocomplete="off">
  <label class="btn btn-outline-info" for="btncheck1" onclick="
               document.getElementById('papaya').src='images/mangoslice2.png'
               
               ">Sliced</label>

  <input type="checkbox" class="btn-check" id="btncheck2" autocomplete="off">
  <label class="btn btn-outline-primary" for="btncheck2" onclick="
               document.getElementById('papaya').src='images/papayasmud.jpg'
               
               ">Smuddy</label>

  <input type="checkbox" class="btn-check" id="btncheck3" autocomplete="off">
  <label class="btn btn-outline-warning" for="btncheck3"  onclick="
               document.getElementById('papaya').src='images/papayawhole.png'
               
               ">Whole</label>
</div>
                     </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Understood</button>
      </div>
    </div>
  </div>
</div>



<!-- Button trigger modal cart
  -->
<a class="btn btn-primary" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
  Link with href
</a>
<button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
  Button with data-bs-target
</button>

<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Offcanvas</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div>
      . In real life you can have the elements you have chosen. Like, text, images, lists, etc.
    </div>
    <div class="dropdown mt-3">
      <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
        Dropdown button
      </button>
      <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="#">Action</a></li>
        <li><a class="dropdown-item" href="#">Another action</a></li>
        <li><a class="dropdown-item" href="#">Something else here</a></li>
      </ul>
    </div>
  </div>
</div>




















       


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script>

 function carts(){
        document.getElementbyId('carts').innerHTML='- 1 +';
 }      
       

  const track = document.querySelector('.carousel-track');
  const slides = Array.from(track.children);
  const prevButton = document.querySelector('.carousel-button.prev');
  const nextButton = document.querySelector('.carousel-button.next');

  let currentSlide = 0;

  function updateSlidePosition() {
    const slideWidth = slides[0].getBoundingClientRect().width;
    track.style.transform = 'translateX(-' + (slideWidth * currentSlide) + 'px)';
  }

  nextButton.addEventListener('click', () => {
    if (currentSlide < slides.length - 1) {
      currentSlide++;
      updateSlidePosition();
    }
  });

  prevButton.addEventListener('click', () => {
    if (currentSlide > 0) {
      currentSlide--;
      updateSlidePosition();
    }
  });

  // Optional: Resize handling
  window.addEventListener('resize', updateSlidePosition);


</script>
</body>
</html>
