<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "onlineshopping"; 

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database Connection lost - " . mysqli_connect_error());
}
?>

