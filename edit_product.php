<?php
include 'database.php';

class ProductManager {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getProductById($id) {
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateProduct($id, $name, $description, $price, $image) {
        $product = $this->getProductById($id);

        if (!$product) {
            return false;
        }

        $image_url = $product['image_url'];
        if ($image['name']) {
            $targetDir = "uploads/";
            $imagePath = $targetDir . basename($image["name"]);
            move_uploaded_file($image["tmp_name"], $imagePath);
            $image_url = $imagePath;
        }

        $sql = "UPDATE products SET name = ?, description = ?, price = ?, image_url = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssdsi", $name, $description, $price, $image_url, $id);
        return $stmt->execute();
    }
}

$productManager = new ProductManager();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: menaxhimiprodukteve.php?status=invalid");
    exit();
}

$id = $_GET['id'];
$product = $productManager->getProductById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = floatval($_POST['price']);
    $image = $_FILES['image'];

    if ($productManager->updateProduct($id, $name, $description, $price, $image)) {
        header("Location: menaxhimiprodukteve.php?status=updated");
        exit();
    } else {
        $message = "Mistake from the updates!";
    }
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edito Produktin</title>
</head>
<body>
    <h2>Edito Produktin</h2>

    <?php if (!empty($message)) { ?>
        <p style="color: red;"><?php echo $message; ?></p>
    <?php } ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <label for="name">Emri:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>

        <label for="price">Price (€):</label>
        <input type="number" id="price" name="price" value="<?php echo $product['price']; ?>" required>

        <label for="image">Actual image:</label>
        <br>
        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" width="150">
        <br><br>
        
        <label for="image">Upload new image:</label>
        <input type="file" id="image" name="image">

        <button type="submit">Renew the product</button>
    </form>

    <p><a href="menaxhimiprodukteve.php">Go back to product manager!</a></p>
</body>
</html>
