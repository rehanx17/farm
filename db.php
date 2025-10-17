<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "farm_ease";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
