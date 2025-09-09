<?php
include 'database.php';

class ProductManager {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getProducts() {
        $sql = "SELECT * FROM products";
        return $this->conn->query($sql);
    }
}

$productManager = new ProductManager();
$products = $productManager->getProducts();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title> <link rel="stylesheet" href="main2.css">
</head>
<body>
 
<div class="navbar">
    <div ><p class="logo">PowerFit Shop</p></div>
    <div class="navheads">
        <a href="index.html">HOME</a>
        <a href="index2.html">PRODUCTS</a>
        <a href="index4.html">ABOUT US</a>
        <a href="contact.html">CONTACT US</a>
        <a href="index3.html">ACCOUNT</a>
        <a href="news.html">NEWS</a>
    </div>
</div>
<br>
<div class="bar">
    <ul>
        <li>Protein</li>
        <li>Creatine</li>
        <li>Vitamins</li>
        <li>Bars&Drinks</li>
        <li>Bunless&Boxes</li>
    </ul>
</div> 
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<div class="container">

    <div class="slide">

       <div class="item" style="background-image: url(./img/proteina1.webp);">
    <div class="content">
        <div class="name">Protein</div>
        <div class="des">"Protein powder booster for <br> support in rebuilding and strengthening muscles."</div>
    </div>
</div>
<div class="item" style="background-image: url(./img/creatin1.avif);">
    <div class="content">
        <div class="name">Creatine</div>
        <div class="des">"Creatine booster for increased energy <br> and maximum performance."</div>
    </div>
</div>
<div class="item" style="background-image: url(./img/vitamin3.avif);">
    <div class="content">
        <div class="name">Vitamins<br>& Minerals</div>
        <div class="des">"Vitamins and minerals <br> are essential for health <br> and the well-being of the body."</div>
    </div>
</div>
<div class="item" style="background-image: url(./img/bars1.avif);">
    <div class="content">
        <div class="name">Cookies</div>
        <div class="des">"Protein-rich cookies <br> for sustained energy and <br> higher performance."</div>
    </div>
</div>

    </div>
    <div class="buto">
        <button class="prev"><</button>
        <button class="next">></button>

    </div>

</div>
<br><br><br><br><br><br><br><br><br><br><br>
<div class="prod">
    <h1 class="tekstip">PRODUCTS</h1>
</div>
<br>
<hr>
<main class="produktet">
<main class="produktet">
    <div class="row1">
        <?php
        if ($products && $products->num_rows > 0) {
            while ($row = $products->fetch_assoc()) {
                echo '<div class="box20">
                        <div class="product">
                            <img src="uploads/' . htmlspecialchars($row['image_url']) . '" alt="' . htmlspecialchars($row['name']) . '" width="280px">
                            <div class="product-info">
                                <h3>' . htmlspecialchars($row['name']) . '</h3>
                                <p>' . htmlspecialchars($row['description']) . '</p>
                                <div class="price">' . number_format($row['price'], 2) . ' €</div>
                                <button class="blejbut">Buy Now</button>
                            </div>
                        </div>
                      </div>';
            }
        } else {
            echo "<p style='text-align: center;'>No Products in stock.</p>";
        }
        ?>
    </div>
</main>
<hr> <br><br>
    <button id="scrollToTopBtn" class="scrollToTopBtn">GO UP     <span>^</span></button>
    <br>
</main>
<div id="orderModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Order process</h2>
        <form id="orderForm">
            <label for="name">Order Name:</label>
            <input type="text" id="name" placeholder="Write your name" required>

            <label for="quantity">Sasia e Produktit:</label>
            <input type="number" id="quantity" min="1" value="1" required>

            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" placeholder="Write your number" required>

            <label for="location">Location:</label>
            <input type="text" id="location" placeholder="Write your addres" required>
            <button type="button" id="getLocation" class="loakcioni">Get location</button>

            <button type="submit" id="submitOrder" class="submitOrder">Order</button>
        </form>
    </div>
</div>


<div id="successMessage" class="success-message">
    ✅ Ordered successfully
</div>


<script src="app2.js"></script>
</body>
</html>
