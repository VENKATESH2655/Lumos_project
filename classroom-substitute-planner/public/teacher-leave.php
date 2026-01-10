<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$teacher_id = $_SESSION['teacher_id'];


$nameQuery = mysqli_query($conn, "
    SELECT name
    FROM teachers
    WHERE teacher_id = $teacher_id
");

$teacher_name = "Teacher";
if ($nameQuery && mysqli_num_rows($nameQuery) === 1) {
    $row = mysqli_fetch_assoc($nameQuery);
    $teacher_name = $row['name'];
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $leave_date = $_POST['leave_date'] ?? '';
    $reason = trim($_POST['reason'] ?? '');

    $response = [
        "status" => "error",
        "msg" => "Unknown error"
    ];

    if ($leave_date === '') {
        $response["msg"] = "Please select a leave date.";
    }
    elseif ($leave_date < date("Y-m-d")) {
        $response["msg"] = "Past dates are not allowed.";
    }
    elseif (strlen($reason) < 5) {
        $response["msg"] = "Reason must be at least 5 characters.";
    }
    else {

        $check = mysqli_query($conn, "
            SELECT 1
            FROM leave_requests
            WHERE teacher_id = $teacher_id
            AND leave_date = '$leave_date'
        ");

        if (mysqli_num_rows($check) > 0) {
            $response["msg"] = "Leave already applied for this date.";
        } else {

            $insert = mysqli_query($conn, "
                INSERT INTO leave_requests (teacher_id, leave_date, reason, status)
                VALUES ($teacher_id, '$leave_date', '$reason', 'pending')
            ");

            if ($insert) {
                $response = [
                    "status" => "success",
                    "msg" => "Leave applied successfully.",
                    "date" => $leave_date,
                    "status_badge" => "Pending"
                ];
            } else {
                $response["msg"] = "Database error. Try again.";
            }
        }
    }

    
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header("Content-Type: application/json");
        echo json_encode($response);
        exit;
    }

    
    $_SESSION['flash_msg'] = $response["msg"];
    header("Location: teacher-leave.php");
    exit;
}


$leaves = mysqli_query($conn, "
    SELECT leave_date, status
    FROM leave_requests
    WHERE teacher_id = $teacher_id
    ORDER BY leave_date DESC
");
?>

<?php include "partials/head.php"; ?>

<div class="container mt-4">

<h4 class="mb-0">
    Welcome, <strong><?= htmlspecialchars($teacher_name) ?></strong>
</h4>
<p class="text-muted mb-4">Teacher Dashboard</p>

<h4>Apply for Leave</h4>

<!-- MESSAGE BOX -->
<div id="msgBox"></div>

<form id="leaveForm">

    <div class="mb-3">
        <input
            type="date"
            name="leave_date"
            class="form-control"
            min="<?= date('Y-m-d') ?>"
            required
        >
    </div>

    <div class="mb-3">
        <textarea
            name="reason"
            class="form-control"
            rows="4"
            placeholder="Enter leave reason (minimum 5 characters)"
            required
        ></textarea>
    </div>

    <button type="submit" class="btn btn-warning">
        Submit Leave
    </button>
</form>

<hr>

<h4>Your Leave History</h4>

<table class="table table-bordered" id="leaveTable">
<tr>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php while ($l = mysqli_fetch_assoc($leaves)) { ?>
<tr>
    <td><?= htmlspecialchars($l['leave_date']) ?></td>
    <td>
        <?php
        if ($l['status'] === 'approved') {
            echo "<span class='badge bg-success'>Approved</span>";
        } elseif ($l['status'] === 'rejected') {
            echo "<span class='badge bg-danger'>Rejected</span>";
        } else {
            echo "<span class='badge bg-warning'>Pending</span>";
        }
        ?>
    </td>
</tr>
<?php } ?>

</table>

</div>

<?php include "partials/footer.php"; ?>


<script>
document.getElementById("leaveForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);

    fetch("teacher-leave.php", {
        method: "POST",
        body: formData,
        headers: {
            "X-Requested-With": "XMLHttpRequest"
        }
    })
    .then(res => res.json())
    .then(data => {
        const box = document.getElementById("msgBox");

        box.innerHTML = `
            <div class="alert alert-${data.status === 'success' ? 'success' : 'danger'} alert-dismissible fade show">
                ${data.msg}
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            </div>
        `;

        if (data.status === "success") {
            const table = document.getElementById("leaveTable");
            const row = table.insertRow(1);
            row.innerHTML = `
                <td>${data.date}</td>
                <td><span class="badge bg-warning">Pending</span></td>
            `;
            form.reset();
        }
    })
    .catch(() => {
        alert("Something went wrong. Try again.");
    });
});
</script>
