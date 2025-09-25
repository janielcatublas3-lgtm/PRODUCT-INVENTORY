<?php
$conn = mysqli_connect("localhost", "root", "", "inventory_121");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>