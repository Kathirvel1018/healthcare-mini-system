<?php
require_once '../config/db.php';
include '../includes/header.php';

$id = (int)$_GET['id'];

$patient = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM patients WHERE patient_id = $id"));
?>

<h2>Visit History — <?= $patient['name'] ?></h2>
<p class="mb-16"><a href="../patients/view.php?id=<?= $id ?>" class="btn btn-secondary">← Back</a></p>

<?php
// SQL: total visits, days between first and last visit
$stats = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT
        COUNT(*) AS total_visits,
        MIN(visit_date) AS first_visit,
        MAX(visit_date) AS last_visit,
        DATEDIFF(MAX(visit_date), MIN(visit_date)) AS days_between
    FROM visits
    WHERE patient_id = $id
"));
?>

<div class="card">
    <h3>Summary (SQL Calculated)</h3>
    <table>
        <tr><td><strong>Total Visits</strong></td><td><?= $stats['total_visits'] ?></td></tr>
        <tr><td><strong>First Visit</strong></td><td><?= $stats['first_visit'] ?></td></tr>
        <tr><td><strong>Last Visit</strong></td><td><?= $stats['last_visit'] ?></td></tr>
        <tr><td><strong>Days Between First &amp; Last</strong></td><td><?= $stats['days_between'] ?> days</td></tr>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
