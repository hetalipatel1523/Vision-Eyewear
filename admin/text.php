


<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = $_POST['customer_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $pincode = $_POST['pincode'];
    $address = $_POST['address'];
    $price = $_POST['price'];
    $payment_option = $_POST['payment_option'];

    // Insert the data into the database
    $insert_query = "INSERT INTO orders (product_id, product_name, customer_name, email, phone, city, pincode, address, price, payment_option) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);

    // Loop through each product in the cart
    foreach ($_POST['product_id'] as $key => $product_id) {
        $product_name = $_POST['product_name'][$key];
        
        // Bind parameters and execute the query
        $stmt->bind_param("isssssdsss", $product_id, $product_name, $customer_name, $email, $phone, $city, $pincode, $address, $price, $payment_option);
        $stmt->execute();
    }

    if ($stmt) {
        // Orders placed successfully
        echo "Order placed successfully!";
    } else {
        // Error handling
        echo "Error placing the order.";
    }
}


$sql_cart = "SELECT * FROM cart";
$all_cart = $conn->query($sql_cart);
$totalPrice = 0;
?>
 
<!DOCTYPE html>
<html lang="en"> 

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart and Checkout</title>
    <link rel="stylesheet" href="cart.css">
</head>

<body>

        <?php
        include_once 'header.php';
        ?>
    </section>
    <section id="home">
        <span>Products in Cart</span>
    </section>
    <main>
        <form method="post">
            <?php
            if (mysqli_num_rows($all_cart) > 0) {
                // There are items in the cart, display them
                while ($row_cart = mysqli_fetch_assoc($all_cart)) {
                    $sql = "SELECT * FROM  products WHERE id=" . $row_cart["product_id"];
                    $all_product = $conn->query($sql);
                    while ($row = mysqli_fetch_assoc($all_product)) {
                        $totalPrice += $row['price'];
            ?>
                        <div class="card">
                        <input type="hidden" name="product_id[]" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="product_name[]" value="<?php echo $row['name']; ?>">
                            <div class="images">
                                <img src="uploaded_img/<?php echo $row['image']; ?>" alt="">
                            </div>
                            <div class="caption">
                                <p class="product_name"><?php echo $row['name']; ?></p>
                                <p class="price"><B><?php echo $row['price']; ?></B></p>
                                <button class="remove" data-id="<?php echo $row['id']; ?>">Remove from cart</button>
                            </div>
                        </div>
            <?php
                    }
                }
            } else {
                // Cart is empty, display a message
                echo "<p>Your cart is empty.</p>";
            }
            ?>
            <div class="total-price">
                <p>Total Price: $<?php echo number_format($totalPrice, 2); ?></p>
            </div>
            <?php if (mysqli_num_rows($all_cart) > 0) { ?>
                <section id="checkout">
                    <h1>Checkout</h1>
                    <label for="customer_name">Customer Name:</label>
                    <input type="text" id="customer_name" name="customer_name" required>
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                    <label for="phone">Phone:</label>
                    <input type="tel" id="phone" name="phone" required>
                    <label for="city">City:</label>
                    <input type="text" id="city" name="city" required>
                    <label for="pincode">Pincode:</label>
                    <input type="text" id="pincode" name="pincode" required>
                    <label for="address">Address:</label>
                    <textarea id="address" name="address" required></textarea>
                    <input type="hidden" name="price" value="<?php echo $totalPrice; ?>">
                    <label for="payment_option">Payment Option:</label>
                    <select id="payment_option" name="payment_option" required>
                        <option value="Credit Card">Credit Card</option>
                        <option value="PayPal">PayPal</option>
                        <!-- Add more payment options as needed -->
                    </select>
                    <button type="submit">Place Order</button>
                </section>
            <?php } ?>
        </form>
    </main>
    <script>
        for (i = 0; i < remove.length; i++) {
            remove[i].addEventListener("click", function(event) {
                var target = event.target;
                var cart_id = target.getAttribute("data-id");
                var xml = new XMLHttpRequest();
                xml.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        target.innerHTML = this.responseText;
                        target.style.opacity = .3;
                    }
                };
                xml.open("GET", "config.php?cart_id=" + cart_id, true);
                xml.send();
            });
        }
    </script>
</body>

</html>
