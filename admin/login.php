<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="../bootstrap/css/bootstrap.css" rel="stylesheet"> 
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
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <title>Fruitluu</title>
  <style>
    body {
      background-color: #ffff;
    }
    .offer, .fruits {
      color: white;
      font-family: 'Chewy', sans-serif;
       font-weight:900;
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
.pick{
       font-family: 'Wellfleet', sans-serif;
       font-weight:900;
}
    img {
      max-width: 100%;
      height: auto;
    }
    a {
      text-decoration: none;
      color: orange;
      transition: transform 0.3s; 
    }

a:hover{
       
        transform: translateY(-7px)
}

.fruit {
  font-family: "Pacifico", sans-serif;
  font-weight: 100;
  font-style: italic;
  color:orange;
}
.button{
       margin:80px 40px;
       }

.serve{

       transition: transform 0.3s;
       
}
.serve:hover{
       transform: translateY(20px)
}

   
  </style>
</head>
<body>



              <div class="container">
                     <div class="row">


                            
                            <div class="col ms-5">
                                   <p class="pics ms-5 mt-5 serve text-center"><img src="../images/avocadoban2.png" class="pics" alt="peach" width="300" /></p>
                            </div>


                            
                            <div class="col-7 mt-5 text-center me-5"> 
                                <h4 class="play-text">Admin Login</h4>
                                
        <?php 
          if(isset($_SESSION['adminerror'])){
            echo "<div class='alert alert-danger'>" . $_SESSION['adminerror']."</div>";
            unset($_SESSION['adminerror']);
          }
        ?>
                                   <h2 class="text-center mt-5 fruit">Fruitluu </h2>
                                  <form method="post" action="process/process_login.php" class="mt-5 ">
               <input type="email" name="email"  class="form-control-lg text-cente"  data-bs-toggle="tooltip" data-bs-placement="top"
        data-bs-custom-class="custom-tooltip"
        data-bs-title="Enter your Username."><br>
                                          <input type="password" name="password"  class="form-control-lg mt-3"   data-bs-toggle="tooltip" data-bs-placement="top"
        data-bs-custom-class="custom-tooltip"
        data-bs-title="Enter Your password."><br>
                                        
                                          <button class="btn btn-outline-warning btn-lg  form-control-md  mt-3 " name="btn" >Log in <i class="fa-solid fa-user-tie"></i></button>

                                         
                                         
                                  </form>
                                   

                                   
       
                            </div>
                            



                            
                     </div>


                     <div class="row mt-5 ">
                            <div class="col mt-5 d-flex links  justify-content-center">

                                   
                                    <div class="me-3 mt-5"><a href="fruitluu.php"  class="me-3 text-success text-center">Home <i class="fa-solid fa-house"></i></a></div>
                                    <div  class="me-3 mt-5"><a href="#" class="me-3 text-success text-center">About </a></div>
                                    <div  class="me-3 mt-5"><a href="Ourmission.php" class="me-3 text-success text-center">Mission </a></div>
                                    <div  class="me-3 mt-5"><a href="#" class="me-3 text-success text-center">Help <i class="fa-solid fa-circle-info"></i> </a></div>
                                    <div  class="me-3 mt-5"><a href="#" class="me-3 text-success text-center">Location <i class="fa-solid fa-location-dot"></i></a></div>
                                    <div  class="me-3 mt-5"><a href="#" class="me-3 text-success text-center">Contact <i class="fa-solid fa-address-book"></i> </a></div>
                                        
                            </div>
                     </div>
 
              </div>

       

     

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
       <script>
              const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
       </script>
</body>
</html>