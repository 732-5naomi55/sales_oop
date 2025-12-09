<?php
session_start();
require "../classes/Product.php";
$id = $_GET['id'];

$product_obj = new Products;
$product = $product_obj->getProduct($id); // ← 必須！ ここで商品情報を取得

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../assets/css/style.css">
  </head>
  <body>

    <nav class="navbar navbar-expand navbar-dark bg-dark" style="margin-bottom: 80px;">
      <div class="container">
        <a href="../classes/dashboard.php" class="navbar-brand">
          <h3><i class="fa-solid fa-house"></i></h3>
        </a>
        <div class="navbar-nav">

          <span class="navbar-text text-dark">Welcome, <?= $_SESSION['username'] ?></span>   

          <form action="../actions/logout.php" method="post" class="d-flex ms-2">
            <button type="submit" class="text-danger bg-transparent border-0"><i class="fa-solid fa-user-xmark text-danger"></i></button>

          </form>
        </div>
      </div>
    </nav>

           <main class="row justify-content-center gx-0">
             <div class="col-4 text-center">
              <i class="fa-solid fa-triangle-exclamation text-warning mx-auto display-4 d-block mb-2"></i>
              <h2 class="text-danger mb-5">DELETE ACCOUNT</h2>
              
              <p class="fw-bold">Are you sure you want to delete your account?</p>

              <div class="row">
                <div class="col">
                  <a href="../classes/dashboard.php" class="btn btn-secondary w-100">Cancel</a>
                </div>
                <div class="col">
                  <form action="../actions/delete.product.php" method="post">
                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                    <button type="submit" class="btn btn-outline-danger w-100">Delete</button>
                  </form>
                </div>
             </div>
           </div>
          </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
  </body>
</html>