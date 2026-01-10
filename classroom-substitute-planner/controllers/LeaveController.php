<?php
include "../config/db.php";

if(isset($_POST['apply'])){

    $teacher_id = $_SESSION['teacher_id'];
    $date   = $_POST['leave_date'];
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    mysqli_query($conn, "
        INSERT INTO leave_requests (teacher_id, leave_date, reason, status)
        VALUES ($teacher_id, '$date', '$reason', 'pending')
    ");

    header("Location: ../public/teacher-leave.php");
    exit;
}
?>
