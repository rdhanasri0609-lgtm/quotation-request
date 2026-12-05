<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rr_industries";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

?>