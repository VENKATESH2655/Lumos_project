<?php
include "../config/db.php";

if(!isset($_SESSION['role'])){
   header("Location: login.php");
   exit;
}

if($_SESSION['role']=="admin"){
   header("Location: admin-dashboard.php");
}else{
   header("Location: teacher-leave.php");
}
