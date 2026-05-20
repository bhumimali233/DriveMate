<?php
$conn = mysqli_connect("localhost", "root", "", "drivemate");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>