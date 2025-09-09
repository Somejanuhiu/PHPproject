<?php
include "user.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];


    $user = new User();

    $message = $user->register($username, $email, $password,);
    echo $message; 
}
?>
