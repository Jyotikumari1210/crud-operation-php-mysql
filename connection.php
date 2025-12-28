<?php
$con=mysqli_connect("localhost","root","","crudoperation");
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>