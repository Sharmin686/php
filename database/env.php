<?php
$dbhost="localhost";
$dbUserName="root";
$dbPassword="";
$dbName="todos_app";

$conn = mysqli_connect($dbhost,$dbUserName,$dbPassword,$dbName);

if(! $conn){
    die("database connection failed: " .mysqli_connect_error());
}

?>