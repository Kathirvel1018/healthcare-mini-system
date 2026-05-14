<?php
require_once '../config/db.php';
include '../includes/header.php';
?>

<h2>📋 Full Summary Report</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Total Visits</th>
        <th>Last Visit</th>
        <th>Days Since Last Visit</th>
        <th>Next Follow-up</th>
        <th>Status</th>
    </tr>
    <?php
    // SQL: Full summary — all calculated inside SQL only
    $result = mysqli_query($conn, "
        SELECT
            p.name,
            CONCAT(
                TIMESTAMPDIFF(YEAR, p.dob, CURDATE()), ' yrs ',
                TIMESTAMPDIFF(MONTH, p.dob, CURDATE()) MOD 12, ' mo'
            ) AS full_age,
            COUNT(v.visit_id) AS total_visits,
            MAX(v.visit_date) AS last_visit,
            DATEDIFF(CURDATE(), MAX(v.visit_date)) AS days_since_last_visit,
            MAX(v.follow_up_due) AS next_followup,
            CASE
                WHEN MAX(v.follow_up_due) IS NULL THEN 'No Visits'
                WHEN MAX(v.follow_up_due) < CURDATE() THEN 'Overdue'
                WHEN MAX(v.follow_up_due) BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) THEN 'Upcoming'
                ELSE 'OK'
            END AS status
        FROM patients p
        LEFT JOIN visits v ON p.patient_id = v.patient_id
        GROUP BY p.patient_id
        ORDER BY p.name
    ");

    while ($row = mysqli_fetch_assoc($result)):
        $badge = 'badge-green';
        if ($row['status'] == 'Overdue')  $badge = 'badge-red';
        if ($row['status'] == 'Upcoming') $badge = 'badge-orange';
        if ($row['status'] == 'No Visits') $badge = 'badge-blue';
    ?>
    <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['full_age'] ?></td>
        <td><?= $row['total_visits'] ?></td>
        <td><?= $row['last_visit'] ?? '—' ?></td>
        <td><?= $row['days_since_last_visit'] !== null ? $row['days_since_last_visit'] . ' days' : '—' ?></td>
        <td><?= $row['next_followup'] ?? '—' ?></td>
        <td><span class="badge <?= $badge ?>"><?= $row['status'] ?></span></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>
