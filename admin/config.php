<?php
$conn = mysqli_connect('localhost', 'root', '', 'cart_db');

if (isset($_GET["id"]) && isset($_GET['name']) && isset($_GET['price']) && isset($_GET['Category'])) {
    $product_id = $_GET["id"];
    $name = $_GET['name'];
    $price = $_GET['price'];
    $category = $_GET['Category'];

    // Sanitize input using mysqli_real_escape_string
    $product_id = mysqli_real_escape_string($conn, $product_id);
    $name = mysqli_real_escape_string($conn, $name);
    $price = mysqli_real_escape_string($conn, $price);
    $category = mysqli_real_escape_string($conn, $category);

    // Use prepared statements to avoid SQL injection
    $sql = "SELECT * FROM cart WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $total_cart = "SELECT * FROM cart";
    $total_cart_result = $conn->query($total_cart);
    $cart_num = mysqli_num_rows($total_cart_result);

    if ($result->num_rows > 0) {
        $in_cart = "already in Cart";

        echo json_encode(["num_cart" => $cart_num, "in_cart" => $in_cart]);
    } else {
        $insert = "INSERT INTO cart (product_id, name, price, product_category) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insert);
        $stmt->bind_param("isss", $product_id, $name, $price, $category);

        if ($stmt->execute()) {
            $in_cart = "added into cart";

            echo json_encode(["num_cart" => $cart_num, "in_cart" => $in_cart]);
        } else {
            echo json_encode(["error" => "It didn't insert"]);
        }
    }
}




if(isset($_GET["cart_id"])){
  $product_id = $_GET["cart_id"];
  $sql = "DELETE FROM cart WHERE product_id = " . $product_id;

  if($conn->query($sql) === TRUE){
    echo "Removed from cart";
  }
}


?>