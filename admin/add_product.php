<?php

@include 'config.php';

if(isset($_POST['add_product'])){

   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_FILES['product_image']['name'];
   $product_image_tmp_name = $_FILES['product_image']['tmp_name'];
   $product_image_folder = 'uploaded_img/'.$product_image;
   $product_category = $_POST['product_category'];

   if(empty($product_name) || empty($product_price) || empty($product_image) || empty($product_category)){
      $message[] = 'please fill out all';
   }else{
      $insert = "INSERT INTO products(name, price, image,category) VALUES('$product_name', '$product_price', '$product_image','$product_category')";
      $upload = mysqli_query($conn,$insert);
      if($upload){
         move_uploaded_file($product_image_tmp_name, $product_image_folder);
         $message[] = 'new product added successfully';
      }else{
         $message[] = 'could not add the product';
      }
   }

};



$product_sql = "SELECT * FROM products";
$product_result = $conn->query($product_sql);
?>

<!DOCTYPE html>
<html>
<head>
</head>
<link rel="stylesheet" href="css/style.css">
<body>
    <div class="container">
<div class="admin-product-form-container">
<form action="<?php $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
      <h3>add a new product</h3>
      <input type="text" placeholder="enter product name" name="product_name" class="box">
      <input type="number" placeholder="enter product price" name="product_price" class="box">
      <input type="file" accept="image/png, image/jpeg, image/jpg" name="product_image" class="box">
      <input type="text" placeholder="category" name="product_category" class="box">
      <input type="submit" class="btn" name="add_product" value="add product">
   </form>

</div>

  

</body>
</html>
