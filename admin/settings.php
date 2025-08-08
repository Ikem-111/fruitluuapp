<?php
session_start();
require_once "classes/Admin.php";
require_once "admin_guard.php";

$admin = new Admin;
$deets = $admin->fetch_admin_details($_SESSION['adminonline']);

// Check if Product ID is passed
if (!isset($_GET['id'])) {
    $_SESSION['adminerror'] = "Product ID missing.";
    header("location:products.php");
    exit;
}

$product_id = $_GET['id'];
$product = $admin->get_product_by_id($product_id);

if (!$product) {
    $_SESSION['adminerror'] = "Product not found.";
    header("location:products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Product</title>
  <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
  <div class="container-fluid">
    <div class="row">

      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
        </div>

        <div class="card mb-4">
          <div class="card-header d-flex justify-content-between">
            <div>Edit Product</div>
            <div><a href="products.php" class="btn btn-success">All Products</a></div>
          </div>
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

            <form action="process/process_product_edit.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">

                <div class="mb-3">
                    <label for="productname">Product Name</label>
                    <input type="text" class="form-control" id="productname" name="productname" value="<?= $product['product_name'] ?>">
                </div>

                <div class="mb-3">
                    <label for="cost">Cost</label>
                    <input type="number" name="cost" id="cost" class="form-control" value="<?= $product['product_price'] ?>">
                </div>

                <div class="mb-3">
                    <label for="text">Product Description</label> <br>
                    <textarea name="text" id="text"><?= $product['product_description'] ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="status">Status</label> <br>
                    <input type="radio" name="status" value="1" <?= $product['product_status'] == 1 ? 'checked' : '' ?>> Active
                    <input type="radio" name="status" value="0" <?= $product['product_status'] == 0 ? 'checked' : '' ?>> Disabled
                </div>

                <div class="mb-3">
                    <label>Current Picture</label> <br>
                    <img src="uploads/<?= $product['product_pix'] ?>" width="150">
                </div>

                <div class="mb-3">
                    <label for="picture">Change Picture</label>
                    <input type="file" name="picture" id="picture" class="form-control">
                </div>

                <div class="mb-3 text-end">
                    <a href="products.php" class="btn btn-outline-dark mx-3">Cancel</a>
                    <a href="products.php" class="btn btn-outline-dark mx-3">update</a>
                    <a href="products.php" class="btn btn-outline-success mx-3"><button name="btn" class="btn btn-primary">Update</button></a>
                </div>
            </form>

          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
