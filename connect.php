<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "records";
$port = 3307;

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    echo "Fail to Connect Database: " . $conn->connect_error;
}

?>