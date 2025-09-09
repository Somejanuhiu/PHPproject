<?php
include 'database.php';

class ProductManager {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function addProduct($name, $description, $price, $image) {
        $targetDir = "uploads/";
        $imagePath = $targetDir . basename($image["name"]);
        move_uploaded_file($image["tmp_name"], $imagePath);

        $sql = "INSERT INTO products (name, description, price, image_url) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssds", $name, $description, $price, $imagePath);
        return $stmt->execute();
    }
}

$productManager = new ProductManager();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['name']) && !empty($_POST['description']) && !empty($_POST['price']) && !empty($_FILES['image']['name'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = floatval($_POST['price']);
        $image = $_FILES['image'];

        if ($productManager->addProduct($name, $description, $price, $image)) {
            $message = "Product added successfully!";
        } else {
            $message = "Error while adding!";
        }
    } else {
        $message = "Fill the form!";
    }
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shto Produkt</title>
</head>
<body>
    <h2>Shto Produkt</h2>

    <?php if (!empty($message)) { ?>
        <p style="color: red;"><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="name">Product Name:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="description">Description:</label>
        <textarea name="description" id="description" required></textarea><br><br>

        <label for="price">Price (€):</label>
        <input type="number" name="price" id="price" step="0.01" required><br><br>

        <label for="image">Image:</label>
        <input type="file" name="image" id="image" accept="image/*" required><br><br>

        <button type="submit">Add the product</button>
    </form>

    <p><a href="menaxhimiprodukteve.php">Review the Products</a></p>
</body>
</html>
