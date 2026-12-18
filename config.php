<?php
// Database connection (XAMPP default: user root, no password)
$conn = mysqli_connect("localhost", "root", "", "mysite");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
