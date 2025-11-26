<?php 

$hostname = "localhost";
$username = "root";
$password = "";
$database = "water_delivery_db";

$conn = mysqli_connect($hostname, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


?>