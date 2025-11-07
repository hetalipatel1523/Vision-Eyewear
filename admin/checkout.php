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
            $stmt->bind_param("isssssdsss", $product_id, $product_name, $customer_name, $email, $phone, $city, $pincode, $address, $product_price, $payment_option); // Use product_price instead of totalPrice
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
    <section>
        <?php
        include_once 'header.php';
        ?>
    </section>
    <section id="home">
        <span>add to cart</span>
    </section>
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
        <section id="checkout">
            <h1>Checkout</h1>
            <form method="post" action="invoice.php">
                <label for="customer_name">Customer Name:</label><br>
                <input type="text" id="customer_name" name="customer_name" required><br>

                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" required><br>

                <label for="phone">Phone:</label><br>
                <input type="tel" id="phone" name="phone" required><br>

                <label for="city">City:</label><br>
                <input type="text" id="city" name="city" required><br>

                <label for="pincode">Pincode:</label><br>
                <input type="text" id="pincode" name="pincode" required><br>

                <label for="address">Address:</label><br>
                <textarea id="address" name="address" required></textarea><br>

                <input type="hidden" name="price" value="<?php echo $totalPrice; ?>">

                <label for="payment_option">Payment Option:</label><br>
                <select id="payment_option" name="payment_option" required>
                    <option value="Cash on delivery">Cash on delivery</option>
                </select><br>

                <?php
                // Display product information for checkout
                $all_cart->data_seek(0); // Reset the result pointer
                while ($row_cart = $all_cart->fetch_assoc()) {
                    $productId = $row_cart["product_id"];
                    $product_name = $row_cart["name"];
                    $product_price = $row_cart["price"];
                    ?>
                    <input type="hidden" name="product_id[]" value="<?php echo $productId; ?>">
                    <input type="hidden" name="product_name[]" value="<?php echo $product_name; ?>">
                    <input type="hidden" name="product_price[]" value="<?php echo $product_price; ?>">
                    <?php
                }
                ?>
                  <div>
                <input type="submit" value="Add" class="btn" id="add_btn">
                <a href="invoice.php" target="_blank"></a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
