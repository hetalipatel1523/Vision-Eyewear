<?php
require_once 'config.php';

$all_cart = null; // Initialize $all_cart variable
$productId = 0; // Initialize productId
$totalPrice = 0;
$customer_name = $email = $phone = $city = $pincode = $address = $payment_option = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = $_POST['customer_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $pincode = $_POST['pincode'];
    $address = $_POST['address'];
    $payment_option = $_POST['payment_option'];

    // Insert the data into the database
    $insert_query = "INSERT INTO orders (product_id, product_name, customer_name, email, phone, city, pincode, address, price, payment_option) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);

    if (is_array($_POST['product_id'])) {
        foreach ($_POST['product_id'] as $key => $product_id) {
            $product_name = $_POST['product_name'][$key];
            $product_price = $_POST['product_price'][$key]; // Get the product price

            // Bind parameters and execute the query
            $stmt->bind_param("isssssdsss", $product_id, $product_name, $customer_name, $email, $phone, $city, $pincode, $address, $product_price, $payment_option);
            $stmt->execute();

            $totalPrice += $product_price; // Update the total price
        }
    } else {
        // Handle the case where $_POST['product_id'] is not an array
    }
}

$sql_cart = "SELECT * FROM cart";
$all_cart = $conn->query($sql_cart);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="css/checkout.css">
</head>
<body>
<header class="header" style="margin-top: 10px;">
    <img src="images/ViSIONNNN.png" alt="logo" style="width: 100px; height: 150x;">
    
            <center><button type="button" onclick="printSlip()">Download Invoice</button>
  
        <button type="button" onclick="continueShopping()">Continue Shopping</button></center>
</header>
   
    <main>
        <table>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
            </tr>
            <?php
            $totalPrice = 0; // Initialize total price here
            while ($row_cart = $all_cart->fetch_assoc()) {
                $productId = $row_cart["product_id"];
                $sql = "SELECT * FROM products WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $productId);
                $stmt->execute();
                $all_product = $stmt->get_result();

                while ($row = $all_product->fetch_assoc()) {
                    // Update the total price here
                    $totalPrice += $row['price'];
                    ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['price']; ?></td>
                    </tr>
                    <?php
                }
            }
            ?>
            <tr class="total price">
                <td><b>Total Price:</b></td>
                <td><b>₹<?php echo number_format($totalPrice, 2); ?></b></td>
            </tr>
        </table>
    </main>
<div>
        <table>
            <thead>
                <th>Customer details</th>
            </thead>
            <tbody>
                <tr>
                    <td>Customer Name: <?php echo $customer_name; ?></td>
                </tr>
                <tr>
                    <td>Email: <?php echo $email; ?></td>
                </tr>
                <tr>
                    <td>Phone: <?php echo $phone; ?></td>
                </tr>
                <tr>
                    <td>City: <?php echo $city; ?></td>
                </tr>
                <tr>
                    <td>Pincode: <?php echo $pincode; ?></td>
                </tr>
                <tr>
                    <td>Address: <?php echo $address; ?></td>
                </tr>
                <tr>
                    <td>Payment method: <?php echo $payment_option; ?></td>
                </tr>
            </tbody>
        </table>
        </div>
        <div class="confirm" style="text-align: center;">
            <h3>Your order has been placed successfully. Thank you for choosing Vision for your shopping needs!</h3>
        </div>
       
        <script>
            function printSlip() {
                window.print();
            }
        </script>
        <script type="text/javascript">
            var id = "<?php echo $order_id; ?>"; // Get the id from PHP
            if (id && !localStorage.getItem('loaderShownForId' + id)) {
                setTimeout(function () {
                    document.querySelector("#loader").style.display = "none";
                    localStorage.setItem('loaderShownForId' + id, 'true');
                }, 3000);
            } else {
                document.querySelector("#loader").style.display = "none";
            }
        </script>
        <script type="text/javascript">
            function continueShopping() {
                localStorage.clear();
                // Add your redirection logic here
                // For example, you can redirect to the home page or any other page.
                window.location.replace("../index.php"); // Replace with your desired URL.
            }
        </script>

</body>
</html>
