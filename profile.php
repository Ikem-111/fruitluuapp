<?php
  session_start();
  require_once "classes/Customer.php";
  require_once "userguard.php";
  // require_once "classes/Payment.php";
  $customer = new Customer;
  $deets = $customer->get_customer($_SESSION['custonline']);


  // $paydeets = $cust->my_transcation($_SESSION['guestonline']);




?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Profile - Fruitluu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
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
    body {
       background-image:url('images/menu3.jpg');
       background-size:cover;
    }
    .profile-card {
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 2rem;
    }
    .profile-image {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid green;
    }
.profile{
       font-family:cursive;
}
a{
  text-decoration:none;
}
  </style>
</head>
<body>
       <!-- Navbar -->
<?php
require_once "partials/header.php";
?>
  <section id="story" class="row py-5 mt-5">
   <div class="col-md-10 offset-1">
     <h2 class="section-title text-start">Welcome <?php echo $deets['cust_fname'];?>!</h2>
    <div>
    
    
<div class="container mt-5">
<?php if (!empty($deets['cust_address'])): ?>
  <div class="alert alert-info mb-4">
    <strong>Chosen Address:</strong> <?php echo htmlspecialchars($deets['cust_address']); ?>
  </div>
<?php endif; ?>
<div class="text-center mb-4">
  <h2 class="profile"> My Profile</h2>
  <p style="font-family:cursive;">Welcome    <?php echo $deets['cust_fname'];?>!    back to Fruitluu, your healthy fruit partner!</p>
</div>
<?php $dp = 'uploads/' . $deets['cust_dp']; ?>


<div class="row justify-content-center">
  <div class="col-md-8 profile-card text-center">
  <img src="<?php echo $dp; ?>" width="150" class="img-thumbnail mb-3" alt="Profile Picture">
    <h4> <?php echo $deets['cust_fname'];?></h4>
      <p class="text-muted">  <?php echo $deets['cust_email'];?>!</p>

      <hr />

      <div class="row text-start mt-4">
        <div class="col-md-6 mb-3">
          <h6>🍍 Subscription Plan:</h6>
          <p>Weekly Fresh Pack (Mon, Wed, Fri)</p>
        </div>
        <div class="col-md-6 mb-3">
          <h6>📦 Recent Orders:</h6>
          <ul class="list-unstyled">
            <li>• </li>
            <li>• Berry Mix (Frozen) - 19th june</li>
            <li>• Mango Cubes - 20th june</li>
          </ul>
        </div>
        <div class="col-md-6 mb-3">
          <h6>🚚 Delivery Address:</h6>
          <p>123 Healthy Lane, Freshville</p>
        </div>
        <div class="col-md-6 mb-3">
          <h6>⚙️ Preferences:</h6>
          <p>Cut, Chilled, Low Sugar</p>
        </div>
      </div>

      <hr />

      <div class="d-grid gap-2 d-md-flex justify-content-md-center">
        <button class="btn btn-warning me-md-2"><a href="settings.php">Edit Profile <i class="fa-solid fa-pen-to-square fa-beat-fade"></i></button>
        <button class="btn btn-outline-danger"><a href="logout.php">Logout <i class="fa-solid fa-right-from-bracket fa-beat-fade"></i></a></button>
      </div>
    </div>
  </div>
</div>
  
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


