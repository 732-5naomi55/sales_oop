<?php
session_start();
require "../classes/User.php";

$user_obj = new User;
$all_users = $user_obj->getAllProducts();
//getAllUsersをgetAllProductsに変更
?>



<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../assets/css/style.css">
  </head>
  <body>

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

    <main class="row justify-content-center gx-0">
      <div class="col-6">
      <h2 class="text-start">Product List</h2>

      
       <div class="col text-end">
                <a href="add.product.php" class="btn btn-outline-info"><i class="fa-solid fa-plus"></i></a>
            </div>
      
      <table class="table table-hover align-middle table-dark">
        <thead>
          <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th><!--for action buttons 1 editとdelete--></th>
            <th><!--for action buttons 2 計算のアイコン用--></th>

          </tr>
        </thead>
        <tbody>
          <?php
          while($product = $all_users->fetch_assoc()){
          ?>

          <tr>
            <td><?= $product['id'] ?></td>
            <td><?= $product['product_name'] ?></td>
            <td><?= $product['price'] ?></td>
            <td><?= $product['quantity'] ?></td>
            <td>
             
            <!--if($_SESSION['id'] == $product['id']){ -->
            
            <a href="edit.php?id=<?= $product['id'] ?>" class="btn btn-outline-warning" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>

             <a href="delete.product.php?id=<?= $product['id'] ?>" class="btn btn-outline-danger" title="Delete"><i class="fa-regular fa-trash-can"></i></a>
             
          <!--上のif文書く時はここに}入れること-->
             
            </td>
            <td>
              <a href="cul-user.php" class="btn btn-outline-success" title="Cul-Cash"><i class="fa-solid fa-cash-register"></i></a>


            </td>
          </tr>
          <?php
          }
          ?>
        </tbody>
      </table>
      </div>
  </main>
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
  </body>
</html>
