<?php
$conn = mysqli_connect("localhost", "root", "", "Company");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

