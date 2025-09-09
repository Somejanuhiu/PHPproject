<?php
session_start();
include 'database.php';

class AdminAuth {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function register($username, $email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO admins (id, username, email, password, created_at) VALUES (NULL, ?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("sss", $username, $email, $hashedPassword);
            if ($stmt->execute()) {
                return true;
            } else {
                return "❌ Mistake on registration! " . $this->conn->error;
            }
        } else {
            return "❌ Wrong Query " . $this->conn->error;
        }
    }
}

$auth = new AdminAuth();
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['username']) && !empty($_POST['email']) && !empty($_POST['password'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        $result = $auth->register($username, $email, $password);

        if ($result === true) {
            header("Location: adminlogin.php"); 
            exit();
        } else {
            $error_message = $result;
        }
    } else {
        $error_message = "⚠️  Please fill the form!";
    }
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register liek Admin</title>
</head>
<body>
    <h2>Register like Admin</h2>

    <?php if (!empty($error_message)) { ?>
        <p style="color: red;"><?php echo $error_message; ?></p>
    <?php } ?>

    <form method="POST" action="">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br><br>

        <button type="submit">Register</button>
    </form>

    <p>You have an account? <a href="adminlogin.php">Login</a></p>
</body>
</html>
