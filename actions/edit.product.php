<?php
include "../classes/Product.php";
session_start();
$product = new Products;

// GETでIDを受け取ってセッションに保存
if(isset($_GET['id'])){
    $_SESSION['id'] = $_GET['id'];
}

// フォーム送信時だけ update() を実行
if(isset($_POST['submit'])){

    $id           = $_POST['id'];
    $product_name = $_POST['product_name'];
    $price        = $_POST['price'];
    $quantity     = $_POST['quantity'];


    $product->update($id, $product_name, $price, $quantity);
}

?>