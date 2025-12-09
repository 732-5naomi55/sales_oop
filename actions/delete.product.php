<?php
include "../classes/Product.php";

$product = new Products;

//$product->delete();

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $product->delete($id);
    header("Location: ../views/dashboard.php");
    exit;
}
?>