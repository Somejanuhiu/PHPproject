<?php
session_start();
require_once "user.php";

$user = new User();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $message = $user->login($username, $password);
    
    echo $message;
    
    if ($message == "✅ Logged In Successfully!") {
        header("Location: index.html");
        exit();
    }
}
?>