<?php
require_once 'config/db.php';
include 'includes/header.php';

// SQL: Get all dashboard stats in one query
$stats = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT
        (SELECT COUNT(*) FROM patients) AS total_patients,
        (SELECT COUNT(*) FROM visits)   AS total_visits,
        (SELECT COUNT(*) FROM visits WHERE follow_up_due < CURDATE()) AS overdue_followups,
        (SELECT COUNT(*) FROM visits WHERE follow_up_due BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)) AS upcoming_followups
"));
?>

<h2>📊 Dashboard</h2>

<div class="stats-grid">
    <div class="stat-card">
        <div class="number"><?= $stats['total_patients'] ?></div>
        <div class="label">Total Patients</div>
    </div>
    <div class="stat-card">
        <div class="number"><?= $stats['total_visits'] ?></div>
        <div class="label">Total Visits</div>
    </div>
    <div class="stat-card">
        <div class="number" style="color:#ea4335"><?= $stats['overdue_followups'] ?></div>
        <div class="label">Overdue Follow-ups</div>
    </div>
    <div class="stat-card">
        <div class="number" style="color:#34a853"><?= $stats['upcoming_followups'] ?></div>
        <div class="label">Follow-ups (Next 7 Days)</div>
    </div>
</div>

<!-- Recent Visits Table -->
<div class="card">
    <h3>Recent Visits</h3>
    <table>
        <tr>
            <th>Patient</th>
            <th>Visit Date</th>
            <th>Days Since Visit</th>
            <th>Follow-up Due</th>
            <th>Status</th>
        </tr>
        <?php
        // SQL: Calculate days since visit and overdue status
        $result = mysqli_query($conn, "
            SELECT
                p.name,
                v.visit_date,
                DATEDIFF(CURDATE(), v.visit_date) AS days_since_visit,
                v.follow_up_due,
                CASE
                    WHEN v.follow_up_due < CURDATE() THEN 'Overdue'
                    WHEN v.follow_up_due BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) THEN 'Upcoming'
                    ELSE 'Done'
                END AS status
            FROM visits v
            JOIN patients p ON v.patient_id = p.patient_id
            ORDER BY v.visit_date DESC
            LIMIT 10
        ");
        while ($row = mysqli_fetch_assoc($result)):
            $badge = $row['status'] == 'Overdue' ? 'badge-red' : ($row['status'] == 'Upcoming' ? 'badge-orange' : 'badge-green');
        ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['visit_date'] ?></td>
            <td><?= $row['days_since_visit'] ?> days ago</td>
            <td><?= $row['follow_up_due'] ?></td>
            <td><span class="badge <?= $badge ?>"><?= $row['status'] ?></span></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
