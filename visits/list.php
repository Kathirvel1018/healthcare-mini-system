<?php
require_once '../config/db.php';
include '../includes/header.php';
?>

<h2>All Visits</h2>
<div class="mb-16">
    <a href="add.php" class="btn btn-primary">+ Add Visit</a>
</div>

<table>
    <tr>
        <th>Patient</th>
        <th>Visit Date</th>
        <th>Days Since Visit</th>
        <th>Fees</th>
        <th>Follow-up Due</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php
    // SQL: days since visit, overdue/upcoming logic
    $result = mysqli_query($conn, "
        SELECT
            p.patient_id,
            p.name,
            v.visit_id,
            v.visit_date,
            DATEDIFF(CURDATE(), v.visit_date) AS days_since_visit,
            (v.consultation_fee + v.lab_fee)   AS total_fee,
            v.follow_up_due,
            CASE
                WHEN v.follow_up_due < CURDATE()
                     THEN 'Overdue'
                WHEN v.follow_up_due BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                     THEN 'Upcoming'
                ELSE 'Done'
            END AS followup_status
        FROM visits v
        JOIN patients p ON v.patient_id = p.patient_id
        ORDER BY v.visit_date DESC
    ");

    while ($row = mysqli_fetch_assoc($result)):
        $badge = 'badge-green';
        if ($row['followup_status'] == 'Overdue')  $badge = 'badge-red';
        if ($row['followup_status'] == 'Upcoming') $badge = 'badge-orange';
    ?>
    <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['visit_date'] ?></td>
        <td><?= $row['days_since_visit'] ?> days ago</td>
        <td>₹<?= $row['total_fee'] ?></td>
        <td><?= $row['follow_up_due'] ?></td>
        <td><span class="badge <?= $badge ?>"><?= $row['followup_status'] ?></span></td>
        <td><a href="../patients/view.php?id=<?= $row['patient_id'] ?>" class="btn btn-primary">View</a></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>
