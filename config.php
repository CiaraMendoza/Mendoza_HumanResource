<?php

$server="localhost";
$username="root";
$password="";
$database="humanresource";

$conn=mysqli_connect(
$server,
$username,
$password,
$database
);

if(!$conn){

die("Database connection failed: ".mysqli_connect_error());

}


?>