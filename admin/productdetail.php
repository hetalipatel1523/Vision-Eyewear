<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
</head>
<link rel="stylesheet" href="css/style.css">
<!-- <link rel="stylesheet" href="styles.css"> -->
<body>
<?php
@include 'config.php';

if(isset($_GET['delete'])){
   $id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM products WHERE id = $id");
   header('location:ProductDetails.php');
};

$select = mysqli_query($conn, "SELECT * FROM products");

?>
<div class="product-display">
   <table class="product-display-table">
      <thead>
      <tr>
         <th>product image</th>
         <th>product name</th>
         <th>product price</th>
         <th>action</th>
         <th>category</th>
      </tr>
      </thead>
      <?php while($row = mysqli_fetch_assoc($select)){ ?>
      <tr>
         <td><img src="uploaded_img/<?php echo $row['image']; ?>" height="100" alt=""></td>
         <td><?php echo $row['name']; ?></td>
         <td>₹<?php echo $row['price']; ?>/-</td>
         <td>
            <a href="UpdateProducts.php?edit=<?php echo $row['id']; ?>" class="btn"> <i class="fas fa-edit"></i> edit </a>
            <a href="ProductDetails.php?delete=<?php echo $row['id']; ?>" class="btn"> <i class="fas fa-trash"></i> delete </a>
         </td>
         <td><?php echo $row['Category']; ?></td>
      </tr>
   <?php } ?>
   </table>
 
</div>

</div>
</body>
</html>