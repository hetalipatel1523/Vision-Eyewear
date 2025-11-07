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
<body>
    <style>
        /* team section  */

/* Add this to your styles.css or create a new CSS file */
.team {
    background-color: #f4f4f4;
    padding: 20px;
    text-align: center;
}

.team h1 {
    font-size: 36px;
}

.team-member {
    display: inline-block;
    margin: 20px;
    text-align: center;
}

.team-member img {
    width: 200px;
    height: 200px;
    border-radius: 50%;
}

.team-member h3 {
    font-size: 24px;
    margin: 10px 0;
}

.team-member p {
    font-size: 16px;
    color: #555;
}

/* footer */

footer {
    background-color:  #010045;
    color: #fff;
    padding: 30px 0;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.footer-logo img {
    max-height: 30px;
}

.footer-links ul {
    font-size: large;
    list-style: none;
    display: flex;
}

.footer-links li {
    margin-right: 20px;
}

.footer-links a {
    text-decoration: none;
    color: #fff;
    font-weight: 600;
}

.footer-social {
    text-align: right;
}

.footer-social h4 {
    margin-bottom: 10px;
}

.footer-social a {
    font-size: 24px;
    color: #fff;
    margin-left: 10px;
    text-decoration: none;
}

.footer-bottom {
    text-align: center;
    margin-top: 20px;
}

.footer-bottom p {
    font-size: 14px;
}

/* media queries */

@media (max-width:991px){

html{
    font-size: 55%;
}
.header{
    padding:2rem;
}
section{
    padding: 2rem ;
}
}

@media (max-width:768px){

#menu-btn{
    display: inline-block;
}



.header .search-form{
    width: 90%;
}

.header .navbar{
    position: absolute;
    top: 110%; right: -110%;
    width: 30rem;
    box-shadow: var(--box-shadow);
    border-radius: .5rem;
    background: #fff;
}

.header .navbar.active{
    right:2rem;
    transition: .4s linear;
}

.header .navbar a{
    font-size: 2rem;
    margin: 2rem 2.5rem;
    display: block;
}
}

@media (max-width: 768px) {
.features .box-container {
    grid-template-columns: repeat(auto-fit, minmax(100%, 1fr)); /* Stack boxes in a single column */
    gap: 2rem;
}


@media (max-width: 768px) {
        /* Adjust the button's styles for smaller screens */
        .btn.view-range {
            margin-left: 0;
            margin-right: 2000px; /* Remove left margin */
            width: 100%; /* Make the button full width */
            text-align: center; /* Center-align the text */
        }
    }

    @media (max-width: 768px) {
        /* Adjust the button's styles for smaller screens */
        #view-range-men {
            margin-top: 20px; /* Add top margin for spacing */
        }
    }

.features .box-container .box {
    padding: 5rem 2rem; /* Reduce padding */
}

.features .box-container .box img {
    height: 10rem; /* Adjust image height */
}

.features .box-container .box h3 {
    font-size: 2rem; /* Adjust font size */
}

.features .box-container .box p {
    font-size: 1.2rem; /* Adjust font size */
}
}

@media (max-width:450px){

html{
    font-size: 50%;
}

.heading{
    font-size: 2.5rem;
}
}

@media screen and (max-width: 768px) {
.footer-container {
    flex-direction: column;
    text-align: center;
}

.footer-links ul {
    flex-direction: column;
}

.footer-links ul li {
    margin: 10px 0;
}

.footer-social {
    margin-top: 20px;
}

.footer-social a {
    margin-right: 0;
}
}
    </style>

<!-- header start -->
<header class="header">
    <img src="images/ViSIONNNN.png" alt="logo" style="width: 100px; height: 150x;">

    <nav class="navbar">
        <a href="#home">Home</a>
        <a href="#categories">Shop</a>
        <a href="about.html">About us</a>
        <a href="contect.html">Contact</a>
    </nav>

    <div class="icons">
        <div class="fas fa-bars" id="menu-btn"></div>
        <div class="fas fa-search" id="search" style="display: none;"></div>
        <div class="fas fa-shopping-cart" id="cart-btn" style="display: none;"></div>
        <div class="fas fa-user" id="login-btn"></div>
    </div>

    <form action="" class="search-form">
        <input type="text" id="search-box" placeholder="Search here...">
        <label for="search-box" class="fas fa-search"></label>
    </form>

    <div class="shopping-cart">
        <div class="box">
            <i class="fas fa-trash"></i>
            <img src="images/goldandskyblue.jpg" alt="" style="width: 100px; height: 100px;">
            <div class="content">
                <h3>Gold and SkyBlue shade</h3>
                <span class="price">₹699/-</span>
                <span class="quantity">qty : 10</span>
            </div>
        </div>
        
        <div class="box">
            <i class="fas fa-trash"></i>
            <img src="images/goldandskyblue.jpg" alt="" style="width: 100px; height: 100px;">
            <div class="content">
                <h3>Gold and SkyBlue shade</h3>
                <span class="price">₹699/-</span>
                <span class="quantity">qty : 10</span>
            </div>
        </div>

        <div class="box">
            <i class="fas fa-trash"></i>
            <img src="images/goldandskyblue.jpg" alt="" style="width: 100px; height: 100px;">
            <div class="content">
                <h3>Gold and SkyBlue shade</h3>
                <span class="price">₹699/-</span>
                <span class="quantity">qty : 10</span>
            </div>
        </div>

        <div class="box">
            <i class="fas fa-trash"></i>
            <img src="images/goldandskyblue.jpg" alt="" style="width: 100px; height: 100px;">
            <div class="content">
                <h3>Gold and SkyBlue shade</h3>
                <span class="price">₹699/-</span>
                <span class="quantity">qty : 10</span>
            </div>
        </div>

        <div class="total" > Total : ₹ 2097/-</div>
        <a href="#" class="btn">checkout</a>
    </div>

    <form action="" class="loginForm">
        <h3>Login</h3>
        <!-- <input type="email" placeholder="your email" class="box" required>
        <input type="password" placeholder="your password" class="box" required>
        <p>Forgot your password<a href="#">Click here</a></p>
        <p>Don't have an account<a href="#" id="createAccountLink">Create now</a></p> -->
        <button class="btn"><a href="login.php">Login</a></button>
        <button class="btn"><a href="logout.php">Logout</a></button>
        <button class="btn"><a href="admin/admi_login.php">Admin</a></button>
    </form>
    
    <!-- <div id="registrationForm" class="form-container">
        <h2>Create Account</h2>
        <form action="#" method="post">
            <label for="newUsername">New Username:</label>
            <input type="text" id="newUsername" name="newUsername" required>
            <br>
            <label for="newPassword">New Password:</label>
            <input type="password" id="newPassword" name="newPassword" required>
            <br>
            <button type="submit">Register</button>
        </form>
    </div> -->
    

</header>
<!-- header end -->

<!-- home section start -->


<section class="home" id="home">

    <div class="content">
        <h3>Discover <span>Perfect</span> Eyeware products</h3>
        <p><b> the latest trends in eyeglasses and sunglasses.</b></p>
        <a href="#categories" class="btn" style="text-decoration: none;">Shop now</a>
    </div>
</section>

<!-- home section end  -->

<div id="rotating-banner">
    <a href="admin/woman.php">
        <img src="images/Old-Web-Banner.webp" alt="Banner Image 1" style="width: 1400px;">
    </a>
</div>

<!-- features -->

<section class="features" id="features">
    <h1 class="heading">Our <span>Features</span></h1>

    <div class="box-container">

        <div class="box">
            <img src="images/feature1.png" alt="" style="width: 150px; height:150px;">
            <h3>Trendy and classic eyewear products </h3>
            <p>dd</p>
            <a href="#" class="btn"> read more</a>
        </div>

        <div class="box">
            <img src="images/feature2.png" alt="" style="width: 150px; height: 150px;">
            <h3>Free delivery</h3>
            <p>grey-transparent-gunmetal-full-rim-square-lenskart-air-switch-la-e151319-c1-eyeglasses_g_7368_04_01_2023</p>
            <a href="#" class="btn"> read more</a>
        </div>

        <div class="box">
            <img src="images/feature3.png" alt="" width="150px" height="150px">
            <h3>Easy payments</h3>
            <p>lenskart-air-la-e13033-c2-eyeglasses_g_3590</p>
            <a href="#" class="btn">read more</a>
        </div>
    </div>
</section>



<!-- categories -->

<section class="categories" id="categories">
    
    <div class="box-container">

        <div class="box">
            <img src="images/man.png" alt="" >
            <h3>Men Eyeglasses</h3>
            <p>Up to 30% off</p>
            <a href="admin/Man.php" class="btn">Shop now </a>
        </div>

        <div class="box">
            <img src="images/woman.png" alt="" >
            <h3>Women Eyeglasses</h3>
            <p>Up to 25% off</p>
            <a href="admin/woman.php" class="btn">Shop now </a>
        </div>

        <div class="box">
            <img src="images/lense.jpg" alt="" >
            <h3>Contact Lenses</h3>
            <p>Up to 30% off</p>
            <a href="admin/lense.php" class="btn">Shop now </a>
        </div>

        <div class="box">
            <img src="images/kids.png" alt="" >
            <h3>Kid Glasses</h3>
            <p>Up to 30% off</p>
            <a href="admin/kids.php" class="btn">Shop now </a>
        </div>
    </div>
</section>
<section class="products" id="products">
    <h1 class="heading">Our <span>products</span> </h1>

    <h1 class="heading" style="font-size: 2.5rem;">men</h1>
  

    <div class="swiper product-slider" id="product1">
        <div class="swiper-wrapper">
            <div class="swiper-slide box" data-product-id="1">
                <img src="Project/gold-sky-blue 1.jpg" alt="">
                <h3>Gold and sky blue</h3>
                <!-- <div class="price">₹9/-</div>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <a href="cart.html?product=1" class="btn">add to cart</a> -->
            </div>

            <div class="swiper-slide box" data-product-id="2">
                <img src="Project/grey-transparent 2.jpg" alt="">
                <h3>grey-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="3">
                <img src="Project/grey-transparent 2.jpg" alt="">
                <h3>vision-air</h3>
            </div>

            <div class="swiper-slide box" data-product-id="4">
                <img src="Project/gold-sky-blue 1.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="5">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="6">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>
        </div>
    </div>

    <!-- <a href="admin/Man.php" class="btn view-range" id="view-range-men" style="margin-left: 480px; ">View Range</a> -->
    <!-- Add this code after your product slides for Men -->
<div class="view-range-button">
    <a href="admin/Man.php" class="btnn view-range" style="text-decoration: none;">View Range</a>
</div>

    <br>
    <br>

    <hr style="border: 2px solid #7B5FC5;">
    <h1 class="heading" style="font-size: 2.5rem;">Women</h1>
    
    <div class="swiper product-slider" data-product-id="7">
        <div class="swiper-wrapper">
            <div class="swiper-slide box">
                <img src="Project/gold-sky-blue 1.jpg" alt="">
                <h3>sky blue</h3>
            </div>

            <div class="swiper-slide box" data-product-id="8">
                <img src="Project/vincent chase 6.jpg" alt="">
                <h3>vincent chase</h3>
            </div>

            <div class="swiper-slide box" data-product-id="9">
                <img src="Project/grey-transparent 2.jpg" alt="">
                <h3>vision-air</h3>
            </div>

            <div class="swiper-slide box" data-product-id="10">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="11">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="12">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="13">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>
        </div>
    </div>
<div class="view-range-button">
    <a href="admin/Man.php" class="btnn view-range" style="text-decoration: none;">View Range</a>
</div>

    <br>
    <br>

    <hr style="border: 2px solid #7B5FC5;">
    <h1 class="heading" style="font-size: 2.5rem;">Contact Lens</h1>

    <div class="swiper product-slider" data-product-id="7">
        <div class="swiper-wrapper">
            <div class="swiper-slide box">
                <img src="Project/gold-sky-blue 1.jpg" alt="">
                <h3>sky blue</h3>
            </div>

            <div class="swiper-slide box" data-product-id="8">
                <img src="Project/vincent chase 6.jpg" alt="">
                <h3>vincent chase</h3>
            </div>

            <div class="swiper-slide box" data-product-id="9">
                <img src="Project/grey-transparent 2.jpg" alt="">
                <h3>vision-air</h3>
            </div>

            <div class="swiper-slide box" data-product-id="10">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="11">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="12">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="13">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>
        </div>
    </div>
<div class="view-range-button">
    <a href="admin/Man.php" class="btnn view-range" style="text-decoration: none;">View Range</a>
</div>

    <br>
    <br>

    <hr style="border: 2px solid #7B5FC5;">
    <h1 class="heading" style="font-size: 2.5rem;">Kids</h1>

    <div class="swiper product-slider" data-product-id="7">
        <div class="swiper-wrapper">
            <div class="swiper-slide box">
                <img src="Project/gold-sky-blue 1.jpg" alt="">
                <h3>sky blue</h3>
            </div>

            <div class="swiper-slide box" data-product-id="8">
                <img src="Project/vincent chase 6.jpg" alt="">
                <h3>vincent chase</h3>
            </div>

            <div class="swiper-slide box" data-product-id="9">
                <img src="Project/grey-transparent 2.jpg" alt="">
                <h3>vision-air</h3>
            </div>

            <div class="swiper-slide box" data-product-id="10">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="11">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="12">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>

            <div class="swiper-slide box" data-product-id="13">
                <img src="Project/Vincent-Chase-VC-E14353-C1-Eyeglasses_G_8503.jpg" alt="">
                <h3>light-blue-transparent</h3>
            </div>
        </div>
    </div>
<div class="view-range-button">
    <a href="admin/Man.php" class="btnn view-range" style="text-decoration: none;">View Range</a>
</div>

</section>

<!-- Team section start -->
<section class="team" id="team">

    <div class="team-member">
        <img src="#" alt="Devloper Photo">
        <h3>Hetali Patel</h3>
        <p>Front-end Developer</p>
        <p>Hetali  Is The Front-End Developer Of This Website...</p>
    </div>
    <div class="team-member">
        <img src="#" alt="Devloper Photo">
        <h3>Ayush Patel</h3>
        <p>Back-end Developer</p>
        <p>Ayush Is The Back-End Developer Of This Website...</p>
    </div>
    <div class="team-member">
        <img src="#" alt="Devloper Photo">
        <h3>Rudra Bhavsar</h3>
        <p>Front-end Developer</p>
        <p>Rudra Is The Front-End Developer Of This Website...</p>
    </div>
</section>
<!-- Team section end -->


<footer>
    <div class="footer-container">
        <div class="footer-logo">
            <img src="images/v.png" alt="Your Eyewear Store" style="width: 100px;">
        </div>
        <div class="footer-links">
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#categories">Shop</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="contect.html">Contact</a></li>
            </ul>
        </div>
        <div class="footer-social">
            <h4>Follow Us</h4>
            <a href="#">
                <img src="images/facebook.png" class="social-media" style="width: 30px; height: 30px;">
            </a>
            <a href="#">
                <img src="images/facebook.png" class="social-media" style="width: 30px; height: 30px;">
            </a>
            <a href="#">
                <!-- <img src="facebook.png" class="social-media" style="width: 30px; height: 28px; padding: 1xpx;"> -->
                <img src="images/instagram.png" class="social-media" style="width: 30px; height: 30px;">
            </a>
        </div>
        <style>
            .footer-links a:hover {
        color: #7B5FC5;
    }
        </style>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2023 Your Eyewear Store</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script src="script.js"></script>    
</body>
</html>