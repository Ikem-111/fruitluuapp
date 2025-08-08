<?php
require_once "../classes/Customer.php";

if (isset($_POST['query'])) {
    $searchTerm = $_POST['query'];

    $c = new Customer;
    $results = $c->search($searchTerm);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Search Results</title>
</head>
<body>



<?php if (!empty($results)): ?>
<div class="container mt-5">
    <div class="d-flex flex-wrap gap-4 justify-content-center">
        <?php foreach ($results as $product): ?>
            <div class="card shadow-sm border-0 rounded-4" style="width: 18rem;" data-id="<?php echo $product['product_id']; ?>">
                <img src="../admin/uploads/<?php echo htmlspecialchars($product['product_pix']); ?>" 
                     class="card-img-top rounded-top-4" 
                     style="height: 200px; object-fit: cover;" 
                     alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo htmlspecialchars($product['product_name']); ?></h5>
                    <span class="badge bg-success mb-2">₦<?php echo htmlspecialchars(number_format($product['product_price'], 2)); ?></span>
                    <p class="text-muted small mb-3"><?php echo htmlspecialchars($product['product_desc'] ?? ''); ?></p>

                  
         <form action="process_cat.php" method="post">
    <input type="hidden" name="productname" value="<?php echo $product['product_name']; ?>">
    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
    <input type="number" name="quantity" value="1" min="1" class="form-control mb-2" style="width: 80px;">
    <button class="btn btn-danger" name="btn" type="submit">Add to Cart</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php else: ?>
     <div class="container">
        <div class="row">
            <div class="col-12 text-center">
              <img src="../images/error1.png" alt="" class="img-fluid">
            </div>
            <div class="col mt-3 text-center">
                <p class="text-center mt-5"> <h3><b><em> Oops...<?php echo htmlspecialchars($searchTerm ?? ''); ?> not found</em></b></h3> ''</p>
            </div>
        </div>
    </div>
  
<?php endif; ?>

</body>
</html>
