<?php
include "../config/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: teacher-leave.php");
    exit;
}


$date = isset($_GET['date']) ? $_GET['date'] : date("Y-m-d");
$day  = date('N', strtotime($date));   // 1–7

include "partials/head.php";
?>

<div class="container mt-4">

<h4>Daily Substitution Overview</h4>

<form method="GET" class="row g-3 mb-3">
    <div class="col-md-4">
        <input type="date" name="date" value="<?= $date ?>" class="form-control" required>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary">View</button>
    </div>
</form>

<table class="table table-bordered text-center">
<tr class="table-light">
    <th>Period</th>
    <th>Class</th>
    <th>Original Teacher</th>
    <th>Substitute</th>
</tr>

<?php
$q = "
SELECT 
    sa.period_no,
    ts.class_name,
    ot.name AS original_teacher,
    st.name AS substitute
FROM substitute_assignments sa
JOIN leave_requests l 
    ON sa.leave_id = l.leave_id
JOIN teachers ot 
    ON l.teacher_id = ot.teacher_id
JOIN teacher_schedule ts
    ON ts.teacher_id = ot.teacher_id
    AND ts.day_of_week = $day
    AND ts.period_no = sa.period_no
JOIN teachers st 
    ON sa.substitute_id = st.teacher_id
WHERE l.leave_date = '$date'
AND l.status = 'approved'
ORDER BY sa.period_no
";

$res = mysqli_query($conn, $q);

if (mysqli_num_rows($res) == 0) {
    echo "<tr><td colspan='4'>No substitutions for this date</td></tr>";
}

while ($row = mysqli_fetch_assoc($res)) {
?>
<tr>
    <td><?= $row['period_no'] ?></td>
    <td><?= $row['class_name'] ?></td>
    <td><?= $row['original_teacher'] ?></td>
    <td><?= $row['substitute'] ?></td>
</tr>
<?php } ?>

</table>

</div>

<?php include "partials/footer.php"; ?>
