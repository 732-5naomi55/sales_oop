<?php
include "../classes/Product.php";

//Create an obj
$product = new Products;

if(isset($_POST['product_name'], $_POST['item_price'])){
    $name = $_POST['product_name'];
    $price = $_POST['item_price'];
    $quantity = $_POST['quantity'] ?? 1; // quantityが空なら1に



    $product->store($name, $price, $quantity);
    

 
}
?>








