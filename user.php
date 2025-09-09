<?php
include "database.php";

class User {
    private $conn;

    public function __construct() {
        $db = new Database(); 
        $this->conn = $db->getConnection();
    }

    public function register($username, $email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashedPassword);
    
        if ($stmt->execute()) {
            return "✅ Registration was successful!";
        } else {
            return "⚠️ Error during registration: " . $this->conn->error;
        }
    }

    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            if (password_verify($password, $row['password'])) {
                return "✅ Login was successful!";
            } else {
                return "⚠️ The password is incorrect!";
            }
        } else {
            return "⚠️ This user does not exist!";
        }
    }
}
?>
