<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "smartcampus";

$conn = new mysqli($host, $user, $password, $database);

if($conn->connect_error){
    die("Connection failed");
}
?>
