<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
</head>
<link rel="stylesheet" href="css/style.css">
<body>
   <style>
      /* Your existing CSS styles here */
   </style>
<?php
@include 'config.php';

$select = mysqli_query($conn, "SELECT * FROM orders");

if (isset($_POST['download_invoice'])) {
    // Include TCPDF library
    require_once('tcpdf/tcpdf_include.php');

    // Create a new TCPDF object
    $pdf = new TCPDF();

    // Set document information
    $pdf->SetCreator('Your Company');
    $pdf->SetAuthor('Your Name');
    $pdf->SetTitle('Invoice');
    $pdf->SetSubject('Invoice');
    $pdf->SetKeywords('Invoice, PDF');

    // Add a page
    $pdf->AddPage();

    // Set font
    $pdf->SetFont('dejavusans', '', 12);

    // Create the invoice content
    $content = "Invoice Details:\n";

    while ($row = mysqli_fetch_assoc($select)) {
        $content .= "Order ID: " . $row['order_id'] . "\n";
        $content .= "Product ID: " . $row['product_id'] . "\n";
        $content .= "Product Name: " . $row['product_name'] . "\n";
        $content .= "Customer Name: " . $row['customer_name'] . "\n";
        $content .= "Email: " . $row['email'] . "\n";
        $content .= "Phone: " . $row['phone'] . "\n";
        $content .= "City: " . $row['city'] . "\n";
        $content .= "Pincode: " . $row['pincode'] . "\n";
        $content .= "Address: " . $row['address'] . "\n";
        $content .= "Price: ₹" . $row['price'] . "\n";
        $content .= "Payment Option: " . $row['payment_option'] . "\n\n";
    }

    // Output the content
    $pdf->MultiCell(0, 10, $content);

    // Output the PDF to the browser for download
    $pdf->Output('invoice.pdf', 'D');
}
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
   <!-- Add a "Place Order" button to download the invoice -->
   <form method="post">
       <button type="submit" name="download_invoice">Place Order</button>
   </form>
</div>

</div>
</body>
</html>
