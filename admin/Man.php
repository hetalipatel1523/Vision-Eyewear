<?php

require_once 'config.php';

$sql = "SELECT * FROM products where category='Man'";
$all_product = $conn->query($sql)
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/men.css">

</head>

<body>
    <style>
        /* CSS for the HTML structure */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;600&display=swap');

:root{
    --golden:#FFD700;
    --tq:#00FFFF;
    --white:#fff;
    --lightblue:#ADD8E6;
    --blue:#00007c;
    --black:#130f40;
    --light-color:#666;
    --box-shadow:0 .5rem 1.5rem rgba(0,0,0,.1);
    --border:.2rem solid rgba(0,0,0,.1);
    --outline:.1re, solid rgba(0,0,0,.1);
    --outline-hover:.2rem solid var(--black);
}


/* Body styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    background-color: #f4f4f4;
}

/* Card styles */
.card {
    width: 250px;
    /* background-color: #d5eaf1; */
    border-radius: 10px;
    margin: 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s;
}

.card:hover {
    transform: scale(1.05);
}


/* Caption styles */
.caption {
    padding: 10px;
}

.product_name {
    font-size: 18px;
    font-weight: bold;
    margin: 5px 0;
}

.price {
    color: #e67e22;
    font-size: 16px;
}

/* Image styles */
.image img {
    width: 100%;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

.image img:hover {
    transform: scale(1.05);
}
/* Add button styles */
.add {
    margin-top: 1rem;
    display: inline-block;
    padding: .8rem 3rem;
    font-size: 1.7rem;
    border-radius: .5rem;
    border: .2rem solid var(--black);
    color: var(--black);
    cursor: pointer;
    background: none;
}

.add:hover {
    background:var(--lightblue);
}

/* Section and main styles */
section {
    width: 100%;
    display: flex;
    justify-content: center;
}

main {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

/* Header styles */
header {
    width: 100%;
    background-color: #333;
    color: #fff;
    text-align: center;
    padding: 20px 0;
}

/* Adjustments for mobile devices */
@media (max-width: 768px) {
    .card {
        width: 80%;
    }
}

    </style>
    <section>
    <header>
        <?php
        include 'header.php';
        ?>
    </header>
    </section>
    <section>
    <main>
        <?php
        while ($row = mysqli_fetch_assoc($all_product)) {
        ?>
            <div class="card">

                    <div class="image">
                        <img src="uploaded_img/<?= $row['image'] ?>">
                    </div>
                    <div class="caption">
                        <p class="product_name"><?php echo $row['name'] ?></p>
                        <p class="price">₹<?php echo $row['price'] ?></p>
                    </div>
                    <input type="hidden" name="hideden_name" value="<?php echo $row['name'];?>">
                    <input type="hidden" name="hideden_price" value="<?php echo $row['price'];?>">
                   
                    <button class="add" data-id="<?php echo $row['id']; ?>" data-name="<?php echo $row['name']; ?>" data-price="<?php echo $row['price']; ?>" data-category="<?php echo $row['Category']; ?>">Add to cart</button>


            </div>
        <?php
        }
        ?>
    </main>
    <script>
    var addButtons = document.getElementsByClassName("add");
    for (var i = 0; i < addButtons.length; i++) {
        addButtons[i].addEventListener("click", function (event) {
            var target = event.target;
            var product_id = target.getAttribute("data-id");
            var name = target.getAttribute("data-name");
            var price = target.getAttribute("data-price");
            var category = target.getAttribute("data-category");

            var xml = new XMLHttpRequest();
            xml.onreadystatechange = function () {
                if (xml.readyState === 4 && xml.status === 200) {
                    var data = JSON.parse(this.responseText);
                    target.innerHTML = data.in_cart;
                }
            };
            xml.open("GET", "config.php?id=" + product_id + "&name=" + name + "&price=" + price + "&Category=" + category, true);
            xml.send();
        });
    }
</script>


    </section>
</body>

</html>