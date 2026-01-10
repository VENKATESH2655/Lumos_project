<?php
include "../config/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: teacher-leave.php");
    exit;
}

include "partials/head.php";

// Read filters
$date    = $_GET['date']    ?? '';
$subject = $_GET['subject'] ?? '';
$teacher = $_GET['teacher'] ?? '';
?>

<style>
/* Page-specific styles */
.page-header {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: white;
    padding: 3rem 0 2rem;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
}

.page-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    opacity: 0.3;
}

.page-header .container {
    position: relative;
    z-index: 1;
}

.page-header h1 {
    font-size: 2.25rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.page-header p {
    font-size: 1.1rem;
    opacity: 0.9;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border-left: 4px solid;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

.stat-card.urgent {
    border-left-color: #ef4444;
    background: linear-gradient(135deg, white 0%, #fef2f2 100%);
}

.stat-card.soon {
    border-left-color: #f59e0b;
    background: linear-gradient(135deg, white 0%, #fffbeb 100%);
}

.stat-card.planned {
    border-left-color: #10b981;
    background: linear-gradient(135deg, white 0%, #f0fdf4 100%);
}

.stat-card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.stat-card.urgent .stat-icon {
    background: #fee2e2;
    color: #ef4444;
}

.stat-card.soon .stat-icon {
    background: #fef3c7;
    color: #f59e0b;
}

.stat-card.planned .stat-icon {
    background: #d1fae5;
    color: #10b981;
}

.stat-label {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-value {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1e293b;
    line-height: 1;
}

.filter-section {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    padding: 2rem;
    margin-bottom: 2rem;
}

.filter-section h5 {
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-label {
    font-weight: 600;
    color: #475569;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.form-control, .form-select {
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    padding: 0.675rem 1rem;
    transition: all 0.2s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.btn-filter {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    border: none;
    color: white;
    padding: 0.675rem 2rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
}

.btn-reset {
    background: #f1f5f9;
    border: 2px solid #e2e8f0;
    color: #64748b;
    padding: 0.675rem 2rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-reset:hover {
    background: #e2e8f0;
    color: #475569;
}

.table-wrapper {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    overflow: hidden;
}

.table-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 1.25rem 1.5rem;
    border-bottom: 2px solid #e2e8f0;
}

.table-header h5 {
    margin: 0;
    font-weight: 700;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.requests-table {
    margin: 0;
    background: white;
}

.requests-table thead th {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    padding: 1rem 1.5rem;
    border: none;
}

.requests-table tbody tr {
    transition: all 0.2s ease;
    border-bottom: 1px solid #f1f5f9;
}

.requests-table tbody tr:hover {
    background: #f8fafc;
}

.requests-table tbody td {
    padding: 1.25rem 1.5rem;
    vertical-align: middle;
    color: #475569;
}

.teacher-cell {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.teacher-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1rem;
}

.teacher-name {
    font-weight: 600;
    color: #1e293b;
}

.subject-badge {
    background: #f1f5f9;
    color: #475569;
    padding: 0.4rem 0.875rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.875rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.date-display {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #64748b;
    font-weight: 500;
}

.urgency-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.8rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.urgency-badge.urgent {
    background: #fee2e2;
    color: #dc2626;
}

.urgency-badge.soon {
    background: #fef3c7;
    color: #d97706;
}

.urgency-badge.planned {
    background: #d1fae5;
    color: #059669;
}

.btn-review {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: white;
    border: none;
    padding: 0.5rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-review:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
    color: white;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-icon {
    width: 120px;
    height: 120px;
    margin: 0 auto 1.5rem;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: #94a3b8;
}

.empty-state h4 {
    color: #475569;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #94a3b8;
    font-size: 1rem;
}

@media (max-width: 768px) {
    .page-header h1 {
        font-size: 1.75rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .teacher-cell {
        flex-direction: column;
        text-align: center;
    }
    
    .requests-table {
        font-size: 0.875rem;
    }
    
    .requests-table td, .requests-table th {
        padding: 0.75rem !important;
    }
}
</style>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-clipboard-list me-2"></i>Pending Leave Requests</h1>
        <p>Review and manage teacher leave applications efficiently</p>
    </div>
</div>

<div class="container pb-5">
    <!-- Statistics Cards -->
    <?php
    $urgent_count = 0;
    $soon_count = 0;
    $planned_count = 0;
    
    $stats_query = "SELECT leave_date FROM leave_requests WHERE status = 'pending'";
    $stats_res = mysqli_query($conn, $stats_query);
    
    while($stat = mysqli_fetch_assoc($stats_res)){
        $days = (strtotime($stat['leave_date']) - time()) / 86400;
        if($days <= 1) $urgent_count++;
        else if($days <= 3) $soon_count++;
        else $planned_count++;
    }
    ?>
    
    <div class="stats-grid">
        <div class="stat-card urgent">
            <div class="stat-card-header">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div>
                    <div class="stat-label">Urgent</div>
                    <div class="stat-value"><?= $urgent_count ?></div>
                </div>
            </div>
            <p class="mb-0" style="color: #64748b; font-size: 0.875rem;">
                Requires immediate attention (≤1 day)
            </p>
        </div>
        
        <div class="stat-card soon">
            <div class="stat-card-header">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <div class="stat-label">Soon</div>
                    <div class="stat-value"><?= $soon_count ?></div>
                </div>
            </div>
            <p class="mb-0" style="color: #64748b; font-size: 0.875rem;">
                Coming up in 2-3 days
            </p>
        </div>
        
        <div class="stat-card planned">
            <div class="stat-card-header">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div>
                    <div class="stat-label">Planned</div>
                    <div class="stat-value"><?= $planned_count ?></div>
                </div>
            </div>
            <p class="mb-0" style="color: #64748b; font-size: 0.875rem;">
                Scheduled more than 3 days ahead
            </p>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <h5><i class="fas fa-filter me-2"></i>Filter Requests</h5>
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label"><i class="fas fa-calendar me-1"></i>Date</label>
                <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label"><i class="fas fa-book me-1"></i>Subject</label>
                <select name="subject" class="form-select">
                    <option value="">All Subjects</option>
                    <?php
                    $sub = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");
                    while($s = mysqli_fetch_assoc($sub)){
                        $sel = ($subject == $s['subject_id']) ? "selected" : "";
                        echo "<option value='{$s['subject_id']}' $sel>{$s['subject_name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label"><i class="fas fa-user me-1"></i>Teacher</label>
                <select name="teacher" class="form-select">
                    <option value="">All Teachers</option>
                    <?php
                    $tq = mysqli_query($conn, "SELECT teacher_id, name FROM teachers WHERE role!='admin' ORDER BY name");
                    while($t = mysqli_fetch_assoc($tq)){
                        $sel = ($teacher == $t['teacher_id']) ? "selected" : "";
                        echo "<option value='{$t['teacher_id']}' $sel>{$t['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-filter flex-grow-1">
                    <i class="fas fa-search me-2"></i>Apply
                </button>
                <a href="admin-dashboard.php" class="btn btn-reset">
                    <i class="fas fa-redo me-1"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Requests Table -->
    <div class="table-wrapper">
        <div class="table-header">
            <h5><i class="fas fa-list me-2"></i>Leave Requests</h5>
        </div>
        <div class="table-responsive">
            <table class="table requests-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>Teacher</th>
                        <th><i class="fas fa-book me-2"></i>Subject</th>
                        <th><i class="fas fa-calendar me-2"></i>Date</th>
                        <th><i class="fas fa-comment me-2"></i>Reason</th>
                        <th><i class="fas fa-flag me-2"></i>Status</th>
                        <th><i class="fas fa-cog me-2"></i>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = "
                    SELECT l.leave_id, l.leave_date, l.reason,
                           t.name, s.subject_name
                    FROM leave_requests l
                    JOIN teachers t ON l.teacher_id = t.teacher_id
                    JOIN subjects s ON t.subject_id = s.subject_id
                    WHERE l.status = 'pending'
                    ";

                    if($date)    $q .= " AND l.leave_date = '" . mysqli_real_escape_string($conn, $date) . "'";
                    if($subject) $q .= " AND t.subject_id = " . (int)$subject;
                    if($teacher) $q .= " AND t.teacher_id = " . (int)$teacher;

                    $q .= " ORDER BY l.leave_date ASC";

                    $res = mysqli_query($conn, $q);
                    
                    if(mysqli_num_rows($res) == 0) {
                        echo "<tr><td colspan='6'>
                                <div class='empty-state'>
                                    <div class='empty-icon'>
                                        <i class='fas fa-inbox'></i>
                                    </div>
                                    <h4>No Pending Requests</h4>
                                    <p>All leave requests have been processed or no requests match your filters</p>
                                </div>
                              </td></tr>";
                    }

                    while($row = mysqli_fetch_assoc($res)){
                        $days = (strtotime($row['leave_date']) - time()) / 86400;

                        if($days <= 1) {
                            $urgency = "<span class='urgency-badge urgent'><i class='fas fa-exclamation-circle'></i>Urgent</span>";
                        } else if($days <= 3) {
                            $urgency = "<span class='urgency-badge soon'><i class='fas fa-clock'></i>Soon</span>";
                        } else {
                            $urgency = "<span class='urgency-badge planned'><i class='fas fa-calendar-check'></i>Planned</span>";
                        }

                        $reason = $row['reason'] ? htmlspecialchars($row['reason']) : "—";
                        $initials = strtoupper(substr($row['name'], 0, 2));
                        $formatted_date = date('M d, Y', strtotime($row['leave_date']));
                    ?>
                    <tr>
                        <td>
                            <div class="teacher-cell">
                                <div class="teacher-avatar"><?= $initials ?></div>
                                <span class="teacher-name"><?= htmlspecialchars($row['name']) ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="subject-badge">
                                <i class="fas fa-book-open"></i>
                                <?= htmlspecialchars($row['subject_name']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="date-display">
                                <i class="far fa-calendar"></i>
                                <?= $formatted_date ?>
                            </div>
                        </td>
                        <td><?= $reason ?></td>
                        <td><?= $urgency ?></td>
                        <td>
                            <a href="substitute-suggestion.php?leave_id=<?= $row['leave_id'] ?>" 
                               class="btn btn-review">
                                <i class="fas fa-eye"></i>
                                Review
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "partials/footer.php"; ?>