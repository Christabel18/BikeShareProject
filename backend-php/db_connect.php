<?php
$servername = "localhost:3306";
$username = "root";
$password = getenv('DB_PASSWORD') ?: ''; // read from environment. This can be updated with actual DB passowrd
$dbname = "BIKE_SHARING_DB";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
