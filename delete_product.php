<?php
include 'database.php';

class ProductManager {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function deleteProduct($id) {
        $sql = "DELETE FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header("Location: menaxhimiprodukteve.php?status=deleted");
            exit();
        } else {
            header("Location: menaxhimiprodukteve.php?status=error");
            exit();
        }
    }
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $productManager = new ProductManager();
    $productManager->deleteProduct($_GET['id']);
} else {
    header("Location: menaxhimiprodukteve.php?status=invalid");
    exit();
}
?>
