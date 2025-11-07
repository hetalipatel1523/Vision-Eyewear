<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
</head>
<link rel="stylesheet" href="css/style.css">
<!-- <link rel="stylesheet" href="styles.css"> -->
<body>
   <style>
      /* Reset default margin and padding for all elements */
* {
    margin: 0;
    padding: 0;
}

/* Set a background color for the entire page */
body {
    background-color: #f0f0f0;
    font-family: Arial, sans-serif;
}

/* Style the page title */
h1 {
    text-align: center;
    background-color: #f0f0f0;
    color: #fff;
    padding: 10px;
}

.product-display {
    margin: 20px;
    max-height: 400px;
    overflow: auto;
}

/* Style the table */
.product-display-table {
    width: 100%;
    border-collapse: collapse;
}


.product-display-table th {
    background-color: #00007c;
    color: #fff;
    padding: 10px;
    text-align: left;
}

.product-display-table tr:nth-child(even) {
    background-color: #f2f2f2;
}

.product-display-table tr:nth-child(odd) {
    background-color: #e0e0e0;
}

.product-display-table td {
    padding: 8px;
}

.back-link {
    text-align: center;
    margin-top: 20px;
}

.product-display-table a {
    color: #0077cc;
    text-decoration: none;
}

   </style>
<?php
@include 'config.php';


$select = mysqli_query($conn, "SELECT * FROM orders");

?>
<div class="product-display">
   <table class="product-display-table">
      <thead>
      										
      <tr>
         <th>order_id</th>
         <th>product_id</th>
         <th>product_name</th>
         <th>customer_name</th>
         <th>email</th>
         <th>phone</th>
         <th>city</th>
         <th>pincode</th>
         <th>address</th>
         <th>price</th>
         <th>payment_option</th>

      </tr>
      </thead>
      <?php while($row = mysqli_fetch_assoc($select)){ ?>
      <tr>
         <td><?php echo $row['order_id']; ?></td>
         <td><?php echo $row['product_id']; ?></td>
         <td><?php echo $row['product_name']; ?></td>
         <td><?php echo $row['customer_name']; ?></td>
         <td><?php echo $row['email']; ?></td>
         <td><?php echo $row['phone']; ?></td>
         <td><?php echo $row['city']; ?></td>
         <td><?php echo $row['pincode']; ?></td>
         <td><?php echo $row['address']; ?></td>
         <td><?php echo $row['price']; ?></td>
         <td><?php echo $row['payment_option']; ?></td>
      </tr>
   <?php } ?>
   </table>
 
</div>

</div>
</body>
</html>