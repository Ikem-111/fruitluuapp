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
  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M9.283 4.002H7.971L6.072 5.385v1.271l1.834-1.318h.065V12h1.312z"/>
</svg>

  <style>

body{
       background-color:#D0C5B3;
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

       .hero-section {
      background-image: url('images/newshop.jpeg'); /* replace with actual team image path */
      background-size: contain;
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
.mission{
        font-family: "Wellfleet", sans-serif;
       font-weight:900;
}

  </style>
</head>
<body>

<!-- Navbar -->
<?php require_once "partials/header.php"; ?>
       <div class="container mt-5">
              <div class="row">
                     <div class="col">
                             <section class="hero-section">
    <div class="hero-overlay">
        
      <h1 class="display-4 fw-bold">United by Fruit. Driven by Purpose.</h1>
      <p class="caption">Spreading wellness one fruit at a time — meet Team Fruitluu.</p>
    </div>
  </section>

  <section class="container py-5">
    <div class="row text-center">
      <div class="col-lg-4 mb-4">
        <h3 class="text-success mission ">Fresh Delivery</h3>
        <p>Powered by nature. Delivered with care. Every box brings a smile.</p>
      </div>
      <div class="col-lg-4 mb-4">
        <h3 class="text-success mission">Customized Packs</h3>
        <p>Kiddo, Young Energy, Golden Wellness – because one size doesn't fit all.</p>
      </div>
      <div class="col-lg-4 mb-4">
        <h3 class="text-success mission">Sustainable Mission</h3>
        <p>100% compostable. Zero waste. Every peel has a purpose.</p>
      </div>
    </div>
  </section>

                     </div>
              </div>
       </div>

      <div class="container mt-5">
       <div class="row">
              <div class="col text-center img-fluid-rounded"><img src="images/fruitluumission.png"/> </div>
              <div class="col  play-text"><h1 style="color:green"><i class="fa-solid fa-people-group"></i></h1>  <p style="color:green;">At  <span style="background-color:orange;">Fruitluu</span> , our mission is to redefine convenience and healthy living by delivering fresh, clean, and pre-cut fruits directly to our customers’ doorsteps.

We understand that in today’s busy world, people struggle to find the time and energy to shop for fruits, clean them properly, slice them, and store them safely. That’s why we created Fruitluu — a service designed to eliminate the stress and hassle from your daily food routine.

Our goal is simple: make fruit consumption easy, enjoyable, and accessible. We carefully source high-quality fruits, handle them with the utmost hygiene, slice them professionally, chill or freeze them to preserve freshness, and deliver them right when you need them — whether for snacking, juicing, smoothies, or meal prep.

We are more than a fruit vendor — we are your fruit prep partner, helping you save time, stay healthy, and enjoy the natural goodness of fruits without lifting a finger.

At Fruitluu, we glue freshness to convenience, and we’re committed to making your healthy lifestyle not just possible — but effortless.</p></div>
       </div>
</div>
      
</div>
</body>
</html>
