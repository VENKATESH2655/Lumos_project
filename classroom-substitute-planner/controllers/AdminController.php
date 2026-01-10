<?php
session_start();
include "../config/db.php";

// SECURITY - ADMIN ONLY
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../public/teacher-leave.php");
    exit;
}

// =========================================================
// 1. ASSIGN SUBSTITUTE
// =========================================================
if (isset($_GET['assign'])) {
    if (!isset($_GET['leave_id'], $_GET['sub_id'], $_GET['period'])) {
        header("Location: ../public/admin-dashboard.php");
        exit;
    }
    
    $leave_id = intval($_GET['leave_id']);
    $sub_id   = intval($_GET['sub_id']);
    $period   = intval($_GET['period']);
    
    // STEP 1: Fetch the Date from Leave Requests
    $date_query = mysqli_query($conn, "SELECT leave_date FROM leave_requests WHERE leave_id = $leave_id");
    $date_row = mysqli_fetch_assoc($date_query);
    
    if (!$date_row) {
        die("Error: Invalid Leave ID");
    }
    
    $leave_date = $date_row['leave_date'];
    
    // STEP 2: Remove existing assignment for this period (Clean slate)
    mysqli_query($conn, "
        DELETE FROM substitute_assignments 
        WHERE leave_id = $leave_id AND period_no = $period
    ");
    
    // STEP 3: Insert New Assignment WITH DATE
    $insert_sql = "
        INSERT INTO substitute_assignments (leave_id, leave_date, substitute_id, period_no) 
        VALUES ($leave_id, '$leave_date', $sub_id, $period)
    ";
    
    if (!mysqli_query($conn, $insert_sql)) {
        die("Error assigning substitute: " . mysqli_error($conn));
    }
    
    // Redirect back to the suggestion page to show the update
    header("Location: ../public/substitute-suggestion.php?leave_id=$leave_id");
    exit;
}

// =========================================================
// 2. APPROVE LEAVE
// =========================================================
if (isset($_GET['approve_all'], $_GET['leave_id'])) {
    $leave_id = intval($_GET['leave_id']);
    
    // Check if assignments match requirements
    $leave = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT leave_date, teacher_id 
        FROM leave_requests 
        WHERE leave_id = $leave_id
    "));
    
    if (!$leave) {
        header("Location: ../public/admin-dashboard.php");
        exit;
    }
    
    $date = $leave['leave_date'];
    $teacher_id = $leave['teacher_id'];
    $day = date('N', strtotime($date));
    
    // Count total periods for the teacher
    $required = mysqli_fetch_row(mysqli_query($conn, "
        SELECT COUNT(*) 
        FROM teacher_schedule 
        WHERE teacher_id = $teacher_id AND day_of_week = $day
    "))[0];
    
    // Count assigned substitutes
    $assigned = mysqli_fetch_row(mysqli_query($conn, "
        SELECT COUNT(DISTINCT period_no) 
        FROM substitute_assignments 
        WHERE leave_id = $leave_id
    "))[0];
    
    // If all periods are covered (or if the teacher has 0 periods that day), approve.
    if ($required == 0 || $required == $assigned) {
        mysqli_query($conn, "
            UPDATE leave_requests 
            SET status = 'approved' 
            WHERE leave_id = $leave_id
        ");
        header("Location: ../public/daily-overview.php");
        exit;
    } else {
        // Not all periods assigned
        header("Location: ../public/substitute-suggestion.php?leave_id=$leave_id&error=assignall");
        exit;
    }
}

// =========================================================
// 3. REJECT LEAVE
// =========================================================
if (isset($_GET['reject'], $_GET['leave_id'])) {
    $leave_id = intval($_GET['leave_id']);
    
    // Delete any draft assignments
    mysqli_query($conn, "
        DELETE FROM substitute_assignments 
        WHERE leave_id = $leave_id
    ");
    
    // Update status to rejected
    mysqli_query($conn, "
        UPDATE leave_requests 
        SET status = 'rejected' 
        WHERE leave_id = $leave_id
    ");
    
    header("Location: ../public/admin-dashboard.php");
    exit;
}

// Default redirect if no params
header("Location: ../public/admin-dashboard.php");
exit;
?>