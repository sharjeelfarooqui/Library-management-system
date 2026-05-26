<?php
$host = "localhost";
$user = "root";
$pass = "29047";
$db   = "DB_assignment";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
