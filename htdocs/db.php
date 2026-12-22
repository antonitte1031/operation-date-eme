<?php

$host = 'YOUR_DB_HOST';
$user = 'YOUR_DB_USERNAME';
$pass = 'YOUR_DB_PASSWORD';
$name = 'YOUR_DB_NAME';

$conn = new mysqli($host, $user, $pass, $name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
