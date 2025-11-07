<?php
require_once 'config.php';

$sql_cart = "SELECT * FROM cart";
$all_cart = $conn->query($sql_cart);
$totalPrice = 0;
$cartIsEmpty = true; // Initialize a flag to check if the cart is empty
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="cart.css">
</head>

<body>
    <style>
       
    /* Add CSS styles for the entire page */
    body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
        margin: 0;
        padding: 0;
    }

    /* Style the heading and other page elements */
    .heading {
        text-align: center;
        background-color: #007BFF;
        color: #FFF;
        padding: 10px;
    }

    .main {
        padding: 20px;
        box-sizing: border-box;
    }

    h1 {
        color: #007BFF;
        text-align: center;
    }

    .card {
        background-color: #FFF;
        border: 1px solid #ddd;
        margin: 10px auto;
        padding: 10px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
    }

    .images img {
        max-width: 15%;
        height: auto;
        /* margin: 0 auto; */
        margin-left: 580px;
    }

    .caption {
        flex: 1 1 100%;
        padding: 10px;
        text-align: center;
    }

    .product_name {
        font-weight: bold;
        margin: 10px 0;
        font-size: large;
    }

    .price {
        color: #000000;
        margin: 10px 0;
        font-size: large;
        font-weight: bold;
    }

    .remove {
        margin-top: 10px;
        background-color: #00007c;
        color: #FFF;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        padding: 5px 10px;
        display: block;
        margin: 0 auto;
    }

    .remove:hover {
        background-color: #FF3300;
    }

    .remove:active {
        background-color: #FF1A00;
        transform: scale(0.95);
    }

    .btn {
        text-align: center;
        margin-left: 1200px;
        margin-bottom: 20px;
        margin-top: 1rem;
        display: block;
        padding: .8rem 2rem;
        font-size: 1.7rem;
        border-radius: .5rem;
        border: .2rem solid var(--black);
        color: var(--black);
        cursor: pointer;
        background: none;
        /* margin: 0 auto; */
        display: block;
    }

    .btn:hover {
        background: var(--lightblue);
    }

    @media screen and (max-width: 768px) {
        .card {
            flex-direction: column;
            align-items: center;
        }

        .remove {
            margin-top: 10px;
        }

        .btn {
            margin: 10px auto;
        }

        .images img {
        max-width: 100%;
        margin-left: auto;
        margin-right: auto;
        }
    }



    </style>
    <!-- Add your CSS styles here if needed -->
    <section>
        <?php include_once 'header.php'; ?>
    </section>
    <section id="home">
        <span>add to cart</span>
    </section>
    <main>
        <h1><?php echo mysqli_num_rows($all_cart); ?> items</h1>
        <hr>
        <?php
        while ($row_cart = mysqli_fetch_assoc($all_cart)) {
            $sql = "SELECT * FROM products WHERE id=" . $row_cart["product_id"];
            $all_product = $conn->query($sql);
            while ($row = mysqli_fetch_assoc($all_product)) {
                $totalPrice += $row['price'];
                $cartIsEmpty = false; // If there are items in the cart, set the flag to false
                ?>
                <div class="card">
                    <div class="images">
                        <img src="uploaded_img/<?php echo $row['image']; ?>" alt="">
                    </div>
                    <div class="caption">
                        <p class="product_name"><?php echo $row['name']; ?></p>
                        <p class="price"><b>₹<?php echo $row['price']; ?>/-</b></p>
                        <button class="remove" data-id="<?php echo $row['id']; ?>">Remove</button>
                    </div>
                </div>
                <?php
            }
        }
        ?>
    </main>
    <div class="btn">
        <?php
        if ($cartIsEmpty) {
            echo "<p>Your cart is empty.</p>";
        } else {
            echo '<a href="checkout.php" style="text-decoration: none;">Checkout</a>';
        }
        ?>
    </div>
    </section>
    <script>
        var remove = document.getElementsByClassName("remove");
        for (i = 0; i < remove.length; i++) {
            remove[i].addEventListener("click", function (event) {
                var target = event.target;
                var cart_id = target.getAttribute("data-id");
                var xml = new XMLHttpRequest();
                xml.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        target.innerHTML = this.responseText;
                        target.style.opacity = 0.3;
                    }
                };
                xml.open("GET", "config.php?cart_id=" + cart_id, true);
                xml.send();
            });
        }
    </script>
</body>
</html>
