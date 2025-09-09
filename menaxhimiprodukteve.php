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

<section class="card">
    <h2>Menage Producta</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price (€)</th>
            <th>Actions</th>
        </tr>
        <?php
        if ($products && $products->num_rows > 0) {
            while ($row = $products->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td><img src='uploads/" . htmlspecialchars($row['image_url']) . "' width='60'></td>
                        <td>" . htmlspecialchars($row['name']) . "</td>
                        <td>" . htmlspecialchars($row['description']) . "</td>
                        <td>" . number_format($row['price'], 2) . "€</td>
                        <td>
                            <a class='btn edit' href='edit_product.php?id=" . $row['id'] . "'>Edit</a>
                            <a class='btn delete' href='delete_product.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No product in stock</td></tr>";
        }
        ?>
    </table>
</section>
