<?php
include "../config/db.php";

if(isset($_POST['login'])){

    
    session_unset();
    session_destroy();
    session_start();

    $email = $_POST['email'];
    $password = $_POST['password'];

    $q = "SELECT * FROM teachers WHERE email='$email'";
    $res = mysqli_query($conn, $q);

    if(mysqli_num_rows($res)==1){
        $user = mysqli_fetch_assoc($res);

        if(password_verify($password,$user['password'])){
            $_SESSION['teacher_id'] = $user['teacher_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            if($user['role']=="admin"){
                header("Location: ../public/admin-dashboard.php");
            }else{
                header("Location: ../public/teacher-leave.php");
            }
            exit;
        }
    }

    header("Location: ../public/login.php?error=1");
    exit;
}
