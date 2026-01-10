<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: teacher-leave.php");
    exit;
}

$leave_id = intval($_GET['leave_id']);

/* ===============================
   FETCH LEAVE + TEACHER + SUBJECT
================================ */
$q = "
SELECT l.leave_date,
       t.teacher_id,
       t.name AS teacher_name,
       s.subject_id,
       s.subject_name
FROM leave_requests l
JOIN teachers t ON l.teacher_id = t.teacher_id
JOIN subjects s ON t.subject_id = s.subject_id
WHERE l.leave_id = $leave_id
";

$leave = mysqli_fetch_assoc(mysqli_query($conn, $q));

$teacher_id   = $leave['teacher_id'];
$teacher_name = $leave['teacher_name'];
$subject_id   = $leave['subject_id'];
$subject_name = $leave['subject_name'];
$date         = $leave['leave_date'];
$day          = date('N', strtotime($date));

/* ===============================
   COUNT PERIODS
================================ */
$total_periods = mysqli_fetch_row(mysqli_query($conn,"
    SELECT COUNT(*)
    FROM teacher_schedule
    WHERE teacher_id = $teacher_id
    AND day_of_week = $day
"))[0];

$assigned_count = mysqli_fetch_row(mysqli_query($conn,"
    SELECT COUNT(DISTINCT period_no)
    FROM substitute_assignments
    WHERE leave_id = $leave_id
"))[0];

include "partials/head.php";
?>

<div class="container mt-4">
    <h4>Substitute Suggestions</h4>
    <p class="text-muted">
    Leave request for <b><?= htmlspecialchars($teacher_name) ?></b>
    (<?= htmlspecialchars($subject_name) ?>) on <b><?= $date ?></b>
    </p>

    <div id="assignment-area">
        <div class="d-flex justify-content-end gap-2 mb-3">

        <?php if ($assigned_count == $total_periods && $total_periods > 0) { ?>
        <a href="../controllers/AdminController.php?approve_all=1&leave_id=<?= $leave_id ?>"
           class="btn btn-success ajax-action"
           data-action="approve">
        <i class='bi bi-check-circle me-2'></i>Approve Leave
        </a>
        <?php } ?>

        <a href="../controllers/AdminController.php?reject=1&leave_id=<?= $leave_id ?>"
           class="btn btn-danger ajax-action"
           data-action="reject">
        <i class='bi bi-x-circle me-2'></i>Reject Leave
        </a>

        </div>

        <?php
        /* ===============================
           LOOP PERIODS
        ================================ */
        $periods = mysqli_query($conn,"
        SELECT period_no, class_name
        FROM teacher_schedule
        WHERE teacher_id = $teacher_id
        AND day_of_week = $day
        ORDER BY period_no
        ");

        while ($p = mysqli_fetch_assoc($periods)) {

        $period = $p['period_no'];
        $class  = $p['class_name'];

        /* GET CURRENT ASSIGNMENT FOR THIS PERIOD */
        $assigned_query = mysqli_query($conn,"
            SELECT sa.substitute_id, t.name as sub_name
            FROM substitute_assignments sa
            JOIN teachers t ON sa.substitute_id = t.teacher_id
            WHERE sa.leave_id = $leave_id AND sa.period_no = $period
        ");
        $assigned_sub = mysqli_fetch_assoc($assigned_query);

        echo "<h5 class='mt-4 mb-3'>Period $period – Class <strong>$class</strong></h5>
        <table class='table table-bordered table-hover'>
        <tr class='table-light'>
            <th>Substitute</th>
            <th>Reason</th>
            <th class='text-center'>Action</th>
        </tr>";

        /* ALWAYS SHOW TOP 3 SUBSTITUTES + HIGHLIGHT ASSIGNED ONE */
        $subs = mysqli_query($conn,"
        SELECT 
            t.teacher_id,
            t.name,

            CASE
                WHEN t.subject_id = $subject_id THEN 'Same Subject'
                ELSE 'Free Period'
            END AS reason

        FROM teachers t

        WHERE 
            t.role = 'substitute'
            AND t.teacher_id != $teacher_id

            AND NOT EXISTS (
                SELECT 1
                FROM substitute_assignments sa
                JOIN leave_requests l2 ON l2.leave_id = sa.leave_id
                WHERE sa.substitute_id = t.teacher_id
                  AND sa.period_no = $period
                  AND l2.leave_date = '$date'
            )

            AND (
                t.subject_id = $subject_id
                OR NOT EXISTS (
                    SELECT 1
                    FROM teacher_schedule ts
                    WHERE ts.teacher_id = t.teacher_id
                      AND ts.day_of_week = $day
                      AND ts.period_no = $period
                )
            )

        ORDER BY
            (t.subject_id = $subject_id) DESC,
            (
                NOT EXISTS (
                    SELECT 1 FROM teacher_schedule ts2
                    WHERE ts2.teacher_id = t.teacher_id
                      AND ts2.day_of_week = $day
                      AND ts2.period_no = $period
                )
            ) DESC

        LIMIT 3;
        ");

        $showed_assigned = false;
        while ($s = mysqli_fetch_assoc($subs)) {
            $is_assigned = $assigned_sub && $assigned_sub['substitute_id'] == $s['teacher_id'];
            $showed_assigned = $showed_assigned || $is_assigned;
            
            $row_class = $is_assigned ? "table-success" : "";
            
            echo "<tr class='$row_class align-middle'>
                <td>
                    <strong>" . htmlspecialchars($s['name']) . "</strong>
                </td>
                <td>
                    " . ($s['reason'] == "Same Subject" 
                        ? "<span class='badge bg-success'><i class='bi bi-star-fill me-1'></i>Same Subject</span>"
                        : "<span class='badge bg-info text-dark'><i class='bi bi-calendar-check me-1'></i>" . $s['reason'] . "</span>"
                    ) . "
                </td>
                <td class='text-center'>";

            if ($is_assigned) {
                echo "<span class='badge bg-success fs-6 px-4 py-2 shadow-sm'>
                        <i class='bi bi-check-circle-fill me-1'></i>Assigned ✓
                      </span>";
            } else {
                echo "<a href='../controllers/AdminController.php?assign=1&leave_id=$leave_id&sub_id={$s['teacher_id']}&period=$period'
                      class='btn btn-outline-success btn-sm px-4 py-2 ajax-action fw-semibold border-2'
                      data-action='assign' data-sub-name='" . addslashes($s['name']) . "'>
                      <i class='bi bi-plus-circle me-1'></i>Assign
                      </a>";
            }

            echo "</td></tr>";
        }

        if ($assigned_sub && !$showed_assigned) {
            echo "<tr class='table-success'>
                <td><strong>" . htmlspecialchars($assigned_sub['sub_name']) . "</strong></td>
                <td><span class='badge bg-success'><i class='bi bi-check-circle-fill me-1'></i>Assigned</span></td>
                <td class='text-center'>
                    <span class='badge bg-success fs-6 px-4 py-2 shadow-sm'>
                        <i class='bi bi-check-circle-fill me-1'></i>Assigned ✓
                    </span>
                </td>
            </tr>";
        }

        echo "</table>";
        }
        ?>
    </div>
</div>

<?php include "partials/footer.php"; ?>

<script>
function bindAjaxActions() {
    document.querySelectorAll('.ajax-action').forEach(btn => {
        // Remove existing listener to prevent bubbling
        const newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);
        newBtn.addEventListener('click', handleClick);
    });
}

function handleClick(e) {
    e.preventDefault();
    
    const btn = e.currentTarget;
    const url = btn.href;
    const action = btn.dataset.action;
    
    // Confirmation before action
    if (action === 'approve' && !confirm('Approve this leave request?')) return;
    if (action === 'reject' && !confirm('Reject this leave request?')) return;
    
    // UI Feedback (Loading)
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
    btn.style.pointerEvents = 'none';
    
    fetch(url)
    .then(response => {
        // Fetch the current page again to refresh table state
        return fetch(window.location.href); 
    })
    .then(response => response.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newContent = doc.querySelector('#assignment-area').innerHTML;
        
        // Update the assignment area content
        document.querySelector('#assignment-area').innerHTML = newContent;
        
        // Re-bind click events for normal flow
        bindAjaxActions();
        
        // --- APPROVE / REJECT LOGIC ---
        if (action === 'approve' || action === 'reject') {
            
            // 1. Show Popup
            alert(action === 'approve' ? "Leave Request Approved Successfully!" : "Leave Request Rejected. For clarification, please contact admin@school.");

            // 2. LOCK UI (Disable all buttons in the area)
            const allButtons = document.querySelectorAll('#assignment-area .btn');
            allButtons.forEach(b => {
                b.classList.add('disabled');          // Bootstrap disabled style
                b.setAttribute('disabled', 'disabled'); // HTML attribute
                b.style.pointerEvents = 'none';       // Prevent clicks
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        btn.innerHTML = originalHTML;
        btn.style.pointerEvents = 'auto';
        alert('Operation failed.');
    });
}

// Initial Bind
document.addEventListener('DOMContentLoaded', bindAjaxActions);
</script>

<style>
.table-hover tbody tr:hover { background-color: #f8f9fa !important; }
.table-success { background-color: #d1fae5 !important; }
.spinner-border-sm { width: 1rem; height: 1rem; }
/* Ensure disabled buttons look clearly disabled */
.btn.disabled, .btn[disabled] {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>