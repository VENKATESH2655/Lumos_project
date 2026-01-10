<?php
include "../../config/db.php";

$action = $_POST['action'] ?? '';


if($action=="assign"){
    $leave_id = intval($_POST['leave_id']);
    $sub_id   = intval($_POST['sub_id']);
    $period   = intval($_POST['period']);

    mysqli_query($conn,"DELETE FROM substitute_assignments 
                        WHERE leave_id=$leave_id AND period_no=$period");

    mysqli_query($conn,"INSERT INTO substitute_assignments (leave_id, substitute_id, period_no)
                        VALUES ($leave_id,$sub_id,$period)");

    echo "assigned";
}


if($action=="approve"){
    $leave_id = intval($_POST['leave_id']);

    $req = mysqli_fetch_row(mysqli_query($conn,"
      SELECT COUNT(*) 
      FROM teacher_schedule ts
      JOIN leave_requests l ON ts.teacher_id=l.teacher_id
      WHERE l.leave_id=$leave_id
      AND ts.day_of_week = DAYOFWEEK(l.leave_date)-1
    "))[0];

    $done = mysqli_fetch_row(mysqli_query($conn,"
      SELECT COUNT(DISTINCT period_no)
      FROM substitute_assignments
      WHERE leave_id=$leave_id
    "))[0];

    if($req==$done){
        mysqli_query($conn,"UPDATE leave_requests SET status='approved' WHERE leave_id=$leave_id");
        echo "approved";
    } else {
        echo "incomplete";
    }
}


if($action=="reject"){
    $leave_id = intval($_POST['leave_id']);

    mysqli_query($conn,"DELETE FROM substitute_assignments WHERE leave_id=$leave_id");
    mysqli_query($conn,"UPDATE leave_requests SET status='rejected' WHERE leave_id=$leave_id");

    echo "rejected";
}
