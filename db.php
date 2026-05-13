<?php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "atrs_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("<div style='font-family:sans-serif;color:red;padding:20px;'>
        <strong>Database Connection Failed:</strong> " . mysqli_connect_error() . "
        <br><br>Make sure XAMPP MySQL is running and you ran atrs_setup.sql first.
    </div>");
}
?>