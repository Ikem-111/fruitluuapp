
<?php
  session_start();
  require_once "classes/Customer.php";
  require_once "userguard.php";
  $guest = new Customer;
  $deets = $guest->get_customer($_SESSION['custonline']);
// require_once "partials/header.php";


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
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-1-circle-fill" viewBox="0 0 16 16">
       <title>Fruitluu</title>
       <style>
        a:hover{
          color:green
        }
       </style>

  <body>
    <div class="container">
      <div class="row">
        <div class="col">
        <a href=""> </a> 
        <a href="fruitluu.php"><i class="fa-solid fa-house fa-beat-fade fa-lg" style="color: #FFD43B;"></i></a>
        </div>
      </div>
    </div>
  <!-- Our Story -->
  <!-- Love Stories -->
  <section  class="container py-5 mt-5">
    <h2 class="text-center section-title">Profile Edit</h2>
    <p class="text-center mb-4">You can edit your profile here.</p>

<?php
 if(isset($_SESSION['custerror'])){
          echo "<p class='alert alert-danger'>".$_SESSION['custerror']."</p>";
          unset($_SESSION['custerror']);
        }
?>
<div class="row">
    <div class="col- rounded bg-warning p-3">
     
        <form action="process/process_settings.php" method="post" enctype="multipart/form-data">
  <div class="row mb-3">
    <label for="firstname" class="col-sm-2 col-form-label">Fullname</label>
    <div class="col-sm-10">
      <input type="text" class="form-control"  name="fullname" value="<?php echo $deets['cust_fname']?>">
    </div>
  </div>
   <div class="row mb-3">
    <label for="lastname" class="col-sm-2 col-form-label">Email</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="lastname" name="email" value="<?php echo $deets['cust_email']?>">
    </div>
  </div>
   <div class="row mb-3">
    <label for="dp" class="col-sm-2 col-form-label">Profile Picture</label>
    <div class="col-sm-10">
      <input type="file" class="form-control" id="dp" name="dp">
    </div>
  </div>
  <!-- <div class="row mb-3">
    <label for="phone" class="col-sm-2 col-form-label">Phone</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="phone" name="phone" value="">
    </div> -->
  </div>
  <div class="row mb-3">
  
 
   
  <button type="submit" class="btn btn-dark mt-3" name="btn">Update Profile</button>
</form>

    </div>
</div>

  
         



  </section>


  </body>
  </html>




