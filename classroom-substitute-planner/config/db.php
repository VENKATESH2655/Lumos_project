<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "classroom_substitute";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
   die("DB error");
}

if(session_status() === PHP_SESSION_NONE){
   session_start();
}
?>
