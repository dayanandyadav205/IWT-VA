<?php
$host = "localhost";
$user = "root"; 
$password = "Abc@12345678";
$database = "iwt-5a";

$conn = mysqli_connect($host, $user, $password, $database);
if ($conn) {
    // echo "Connection successful";
}else {
    echo "connection failed";
}