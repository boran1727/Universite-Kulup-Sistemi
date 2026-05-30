<?php
$host = "localhost";
$user = "kulup_user";
$pass = "Sifre123!";
$db = "uni_kulupler";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Bağlantı Hatası: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>