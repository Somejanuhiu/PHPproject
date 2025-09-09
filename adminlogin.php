<?php
session_start();
include 'database.php';

class AdminAuth {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function login($username_or_email, $password) {
        $sql = "SELECT * FROM admins WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ss", $username_or_email, $username_or_email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();

                if (password_verify($password, $row['password'])) {
                    $_SESSION['admin_id'] = $row['id'];
                    $_SESSION['admin_username'] = $row['username'];
                    
                    header("Location: test.php");
                    exit();
                } else {
                    return "⚠️ The Password is Incorrect";
                }
            } else {
                return "⚠️ This admin doesn't exist";
            }
        } else {
            return "⚠️ Wrong query connect " . $this->conn->error;
        }
    }
}

$auth = new AdminAuth();
$error_message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['username_or_email']) && !empty($_POST['password'])) {
        $username_or_email = trim($_POST['username_or_email']);
        $password = trim($_POST['password']);

        $error_message = $auth->login($username_or_email, $password);
    } else {
        $error_message = "⚠️ Please fill the form!";
    }
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in as Admin</title>
</head>
<body>
    <h2>Login as Admin</h2>

    <?php if (!empty($error_message)) { ?>
        <p style="color: red;"><?php echo $error_message; ?></p>
    <?php } ?>

    <form method="POST" action="">
        <label for="username_or_email">Username or email:</label>
        <input type="text" name="username_or_email" id="username_or_email" required><br><br>
        
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br><br>
        
        <button type="submit">LogIn</button>
    </form>
</body>
</html>
