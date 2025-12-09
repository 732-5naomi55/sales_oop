<?php
session_start();
require "../classes/Product.php";


$user_obj    = new Products();
$product     = $user_obj->getProduct($_GET['id']);
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../assets/css/style.css">
  </head>
  <body class=bg-light>
    <nav class="navbar navbar-expand-lg navbar-light bg-light position-relative" style="margin-bottom: 80px;">
      <div class="container d-flex align-items-center justify-content-between">

        <a href="dashboard.php" class="navbar-brand mb-0">
          <h3><i class="fa-solid fa-house"></i></h3>
        </a>

        <div class="navbar-nav text-center">
  
          <span class="navbar-text text-dark">Welcome, <?= $_SESSION['username'] ?></span>   

          <form action="../actions/logout.php" method="post" class="d-flex ms-2">
            <button type="submit" class="text-danger bg-transparent border-0"><i class="fa-solid fa-user-xmark text-danger"></i></button>
          </form>
        </div>
      </div>
    </nav>


    <div style="height: 100vh">
      <div class="row h-100 m-0">
        <div class="card w-25 my-auto mx-auto">
          <div class="card-header bg-white border-0 py-3">
            <h1 class="text-center text-warning"><i class="fa-solid  text-warning fa-pen-to-square"></i>Edit Product</h1>
          </div>
          <div class="card-body">
            <form action="../actions/edit.product.php" method="post">

           <input type="hidden" name="id" value="<?= $product['id'] ?>">



                <label for="product_name" class="form-label">Product Name</label>
              <input type="text" name="product_name" class="form-control mb-2" value="<?= $product['product_name'] ?>" required autofocus>
              
              <div class="row mb-3">
                       <div class="col-6">
                        <label for="price" class="form-label small fw-bold"  >Price</label>
                        <div class="input-group">
                            <div class="input-group-text">$</div>
                            <input type="number" name="price" id="item_price" class="form-control" value="<?= $product['price'] ?>"  step="any" required>
                        </div>
                    </div>
              
                <div class="col-6">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" name="quantity" id="quantity" class="form-control" value="<?= $product['quantity'] ?>" required autofocus>
              </div>
            </div>
            
              <button type="submit" name="submit" class="btn btn-warning w-100">Edit</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
  </body>
</html>
