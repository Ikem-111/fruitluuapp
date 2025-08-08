<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Profile - Fruitluu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-image: url('images/planbg.jpg');
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }
.fruit{
       color:#E86816;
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
    .profile {
      font-family: cursive;
    }
    .note {
      font-style: italic;
      color: #555;
    }
    .pack-section {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 10px;
      margin-bottom: 2rem;
      padding: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
   
  </style>
</head>
<body>

  <!-- Navbar -->
  <?php require_once "partials/header.php"; ?>

  <div class="container">

    <!-- Elderly Pack -->
    <div class="row align-items-center pack-section">
      <div class="col-md-6">
        <h2>🧓 Elderly Wellness Pack</h2>
        <p>Soft, heart-friendly fruits that aid digestion and support aging gracefully.</p>
        <ul>
          <li>Papaya – digestive enzyme boost</li>
          <li>Avocado slices – heart-healthy fats</li>
          <li>Blueberries – brain antioxidants</li>
          <li>Peeled apple slices – gentle fiber</li>
          <li>Kiwi slices – vitamin C & potassium</li>
        </ul>
        <p class="note">+ Herbal tea sachet | Info card on heart & gut health</p>
             <button class="btn btn-dark">Get Now</button>
      </div>
      <div class="col-md-6 text-center">
        <img src="images/grandma.jpg" alt="elderly pack" class="img-fluid rounded" />
      </div>
    </div>

    <!-- Young Adult Pack -->
    <div class="row align-items-center flex-md-row-reverse pack-section">
      <div class="col-md-6">
        <h2>🧑 Young Adult Energy Pack</h2>
        <p>Energizing, skin-friendly fruits rich in vitamins and antioxidants.</p>
        <ul>
          <li>Mango slices – energy and vitamin A</li>
          <li>Mixed berries – anti-aging & skin health</li>
          <li>Grapefruit/orange – immune support</li>
          <li>Apple slices – fiber and gut health</li>
          <li>Dates or figs – natural sweet energy</li>
        </ul>
        <p class="note">+ Chia seed sachet | Fruit-infused water pouch</p>
             <button class="btn btn-dark">Get Now</button>
      </div>
      <div class="col-md-6 text-center">
        <img src="images/girl.jpg" alt="young adult pack" class="img-fluid rounded" />
      </div>
    </div>

    <!-- Kids Pack -->
    <div class="row align-items-center pack-section">
      <div class="col-md-6">
        <h2>🧒 Kids’ Smart Snack Pack</h2>
        <p>Safe, fun, and nutritious snacks for growing minds and strong immunity.</p>
        <ul>
          <li>Banana slices – soft and energizing</li>
          <li>Melon balls – hydrating & sweet</li>
          <li>Strawberries (halved) – immune boost</li>
          <li>Avocado cubes – brain-healthy fats</li>
          <li>Steamed apple chunks – gentle and tasty</li>
        </ul>
        <p class="note">+ Fun fact card | Nut butter dip (if allergy-safe)</p>
             <button class="btn btn-dark">Get Now</button>
      </div>
      <div class="col-md-6 text-center">
        <img src="images/kid.jpg" alt="kids snack pack" class="img-fluid rounded" />
      </div>
    </div>

  </div>
  <!-- Footer -->
   <?php require_once "partials/footer.php"; ?>
       </div>


  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
