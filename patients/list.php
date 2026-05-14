<?php
require_once '../config/db.php';
include '../includes/header.php';
?>

<h2>All Patients</h2>
<div class="mb-16">
    <a href="add.php" class="btn btn-primary">+ Add Patient</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Full Age</th>
        <th>Join Date</th>
        <th>Phone</th>
        <th>Total Visits</th>
        <th>Actions</th>
    </tr>
    <?php
    // SQL calculates: age in years, age in years+months, join date parts, total visits
    $result = mysqli_query($conn, "
        SELECT
            p.patient_id,
            p.name,
            p.phone,
            p.dob,
            p.join_date,
            TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS age_years,
            CONCAT(
                TIMESTAMPDIFF(YEAR, p.dob, CURDATE()), ' yrs ',
                TIMESTAMPDIFF(MONTH, p.dob, CURDATE()) MOD 12, ' mo'
            ) AS full_age,
            YEAR(p.join_date)  AS join_year,
            MONTH(p.join_date) AS join_month,
            DAY(p.join_date)   AS join_day,
            COUNT(v.visit_id)  AS total_visits
        FROM patients p
        LEFT JOIN visits v ON p.patient_id = v.patient_id
        GROUP BY p.patient_id
        ORDER BY p.patient_id
    ");

    while ($row = mysqli_fetch_assoc($result)):
    ?>
    <tr>
        <td><?= $row['patient_id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['age_years'] ?> yrs</td>
        <td><?= $row['full_age'] ?></td>
        <td><?= $row['join_year'] ?>-<?= $row['join_month'] ?>-<?= $row['join_day'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td><?= $row['total_visits'] ?></td>
        <td class="actions">
            <a href="view.php?id=<?= $row['patient_id'] ?>" class="btn btn-primary">View</a>
            <a href="edit.php?id=<?= $row['patient_id'] ?>" class="btn btn-success">Edit</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>
