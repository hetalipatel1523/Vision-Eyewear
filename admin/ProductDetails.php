<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete responsive E-Commerce website</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<style>
    .bt {
        width: 15%;
        background-color: white;
        color: #010045;
        display: block;
        cursor: pointer;
        border-color: #010045;
        border-radius: .5rem;
        margin-top: 1rem;
        font-size: 1.7rem;
        padding: 1rem 3rem;
    }
</style>

<body>
    <!-- header start -->
    <header class="header">
        <img src="images/ViSIONNNN.png" alt="logo" style="width: 100px; height: 150x;">


        <nav class="navbar">
            <h1>Admin panel</h1>
        </nav>

        <div class="icons">
            <div class="fas fa-bars" id="cart-btn"></div>
        </div>


        <div class="menu">
            <ul>
                <li><a href="CustomerDetails.php">Customer Details</a></li>
                <li><a href="ProductDetails.php">Product Details</a></li>
                <li><a href="AddProducts.php">Add Products</a></li>
                <li><a href="Customer Order.php">Customer Order Details</a></li>
                <li><a href="../index.php">Log Out</a></li>
            </ul>
        </div>
    </header>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
    <section id="home">
        <div class="heading">
            <span>Man's Eyeglases</span>
        </div>
        <?php include 'productdetail.php'; ?>
    </section>
</body>

</html>