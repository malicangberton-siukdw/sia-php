<?php
$conn = mysqli_connect("localhost", "root", "git init", "sia-php");
if (!$conn) {
    die("Connection failed:. Alasan : " . mysqli_connect_error());
}