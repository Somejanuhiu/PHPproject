<?php
class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "powerfit_shop";
    private $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
        
        if ($this->conn->connect_error) {
            die("❌ Could not connect " . $this->conn->connect_error);
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>