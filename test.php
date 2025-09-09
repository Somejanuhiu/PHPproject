<?php
session_start();
include 'database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$db = new Database();
$conn = $db->getConnection(); 

?>


<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin Panel</title>
    <link rel="stylesheet" href="Dashboard.css">
</head>
<body>

<div class="dashboard-container">
    <aside class="sidebar">
        <h2>Dashboard</h2>
        <ul>
            <li><a href="test.php" class="active">Dashboard</a></li>
            <li><a href="shto_produkte.php">Add Products</a></li>
            <li><a href="menaxhimiprodukteve.php">Menage Products</a></li>
            <li><a href="logouta.php">Log Out</a></li>
        </ul>
    </aside>

    <main class="content">
        <h1>Welcome, <?php echo $_SESSION["admin_username"]; ?>!</h1>
        
        <section class="card">
    <h2>Contact List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Sent Date</th>
        </tr>

        <?php
        $sql = "SELECT id, name, email, message, submitted_at FROM messages ORDER BY submitted_at DESC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["id"] . "</td>
                        <td>" . htmlspecialchars($row["name"]) . "</td>
                        <td>" . htmlspecialchars($row["email"]) . "</td>
                        <td>" . htmlspecialchars($row["message"]) . "</td>
                        <td>" . $row["submitted_at"] . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No data available</td></tr>";
        }
        ?>
    </table>
</section>

        
        <section class="card">
            <h2>Menage the products</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price (€)</th>
                    <th>Action</th>
                </tr>
                <?php
                $sql = "SELECT * FROM products";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . $row['id'] . "</td>
                                <td><img src='uploads/" . htmlspecialchars($row['image_url']) . "' width='60'></td>
                                <td>" . htmlspecialchars($row['name']) . "</td>
                                <td>" . htmlspecialchars($row['description']) . "</td>
                                <td>" . number_format($row['price'], 2) . "€</td>
                                <td>
                                    <a class='btn edit' href='edit_product.php?id=" . $row['id'] . "'>Edito</a>
                                    <a class='btn delete' href='delete_product.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No Product in stock</td></tr>";
                }
                ?>
            </table>
        </section>

    </main>
</div>

</body>
</html>
