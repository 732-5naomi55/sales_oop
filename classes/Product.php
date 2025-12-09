<?php
require_once "Database.php";

class Products extends Database{

  public function store($product_name, $price, $quantity = 1){

    $sql = "INSERT INTO products (product_name, price, quantity) VALUES ('$product_name', '$price', '$quantity')";

    if($this->conn->query($sql)) {
      header('location: ../views/dashboard.php'); //go to dashboard.php
      exit;
    } else {
     die('Error creating the product: ' . $this->conn->error); 
    }
  }

  public function getAllProducts(){
        $sql = "SELECT * FROM products";
        if($result = $this->conn->query($sql)){
            return $result;
        } else {
            die('Error retrieving products: ' . $this->conn->error);
        }
    }
    
    public function getProduct($id){
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $this->conn->query($sql);
    if($result){
        return $result->fetch_assoc(); // 1行だけ取り出す
    } else {
        die("Error: " . $this->conn->error);
    }
}




        #update の部分
 public function update($id, $product_name, $price, $quantity){
          

              $sql = "UPDATE products SET product_name = '$product_name',  price ='$price', quantity = '$quantity' WHERE id = $id";

            if($this->conn->query($sql)){
              header('location: ../views/dashboard.php');
        exit;
    } else {
        die('Error updating the product: ' . $this->conn->error);
    }
}

  //deleteの部分
  public function delete($id){
    //session_start();
    //$id = $_SESSION['id'];

    $sql ="DELETE FROM products WHERE id = $id";

    if($this->conn->query($sql)){
      header('Location: ../views/dashboard.php');
      exit;
    } else {
      die('Error deleting the product: ' . $this->conn->error);
      }
    }
}          
?>
