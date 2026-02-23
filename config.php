<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "A_D_H";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>