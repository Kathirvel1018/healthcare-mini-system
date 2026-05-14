<?php
require_once '../config/db.php';
include '../includes/header.php';
?>

<h2>📅 Follow-Up Report</h2>

<!-- UPCOMING FOLLOW-UPS -->
<div class="card">
    <h3>🟡 Upcoming Follow-ups (Next 7 Days)</h3>
    <table>
        <tr><th>Patient</th><th>Visit Date</th><th>Follow-up Due</th><th>Days Left</th></tr>
        <?php
        // SQL: follow_up_due within next 7 days from today
        $result = mysqli_query($conn, "
            SELECT p.name, v.visit_date, v.follow_up_due,
                   DATEDIFF(v.follow_up_due, CURDATE()) AS days_left
            FROM visits v
            JOIN patients p ON v.patient_id = p.patient_id
            WHERE v.follow_up_due BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
            ORDER BY v.follow_up_due
        ");
        while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['visit_date'] ?></td>
            <td><?= $row['follow_up_due'] ?></td>
            <td><span class="badge badge-orange"><?= $row['days_left'] ?> days</span></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- OVERDUE FOLLOW-UPS -->
<div class="card">
    <h3>🔴 Overdue Follow-ups</h3>
    <table>
        <tr><th>Patient</th><th>Visit Date</th><th>Follow-up Was Due</th><th>Days Overdue</th></tr>
        <?php
        // SQL: follow_up_due < today
        $result = mysqli_query($conn, "
            SELECT p.name, v.visit_date, v.follow_up_due,
                   DATEDIFF(CURDATE(), v.follow_up_due) AS days_overdue
            FROM visits v
            JOIN patients p ON v.patient_id = p.patient_id
            WHERE v.follow_up_due < CURDATE()
            ORDER BY days_overdue DESC
        ");
        while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['visit_date'] ?></td>
            <td><?= $row['follow_up_due'] ?></td>
            <td><span class="badge badge-red"><?= $row['days_overdue'] ?> days overdue</span></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- MISSED FOLLOW-UPS (no visit after follow_up_due) -->
<div class="card">
    <h3>⛔ Missed Follow-ups (No Visit After Due Date)</h3>
    <table>
        <tr><th>Patient</th><th>Follow-up Was Due</th><th>Status</th></tr>
        <?php
        // SQL: overdue + no newer visit after follow_up_due date
        $result = mysqli_query($conn, "
            SELECT p.name, v.follow_up_due
            FROM visits v
            JOIN patients p ON v.patient_id = p.patient_id
            WHERE v.follow_up_due < CURDATE()
              AND NOT EXISTS (
                SELECT 1 FROM visits v2
                WHERE v2.patient_id = v.patient_id
                  AND v2.visit_date > v.follow_up_due
              )
            GROUP BY p.patient_id
        ");
        while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['follow_up_due'] ?></td>
            <td><span class="badge badge-red">Missed</span></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
