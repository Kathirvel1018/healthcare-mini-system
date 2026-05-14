<?php
require_once '../config/db.php';
include '../includes/header.php';
?>

<h2>📆 Monthly Report</h2>

<!-- VISITS PER MONTH (Last 6 months) -->
<div class="card">
    <h3>Visits Per Month (Last 6 Months)</h3>
    <table>
        <tr><th>Month</th><th>Visit Count</th></tr>
        <?php
        // SQL: group visits by month, last 6 months
        $result = mysqli_query($conn, "
            SELECT
                DATE_FORMAT(visit_date, '%Y-%M') AS month_name,
                COUNT(*) AS visit_count
            FROM visits
            WHERE visit_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY YEAR(visit_date), MONTH(visit_date)
            ORDER BY YEAR(visit_date), MONTH(visit_date)
        ");
        while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['month_name'] ?></td>
            <td><?= $row['visit_count'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- PATIENTS JOINED PER MONTH -->
<div class="card">
    <h3>Patients Joined Per Month</h3>
    <table>
        <tr><th>Month</th><th>Patients Joined</th></tr>
        <?php
        // SQL: group patients by join month
        $result = mysqli_query($conn, "
            SELECT
                DATE_FORMAT(join_date, '%Y-%M') AS month_name,
                COUNT(*) AS joined_count
            FROM patients
            GROUP BY YEAR(join_date), MONTH(join_date)
            ORDER BY YEAR(join_date), MONTH(join_date)
        ");
        while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['month_name'] ?></td>
            <td><?= $row['joined_count'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- INACTIVE PATIENTS (no visit in 180+ days) -->
<div class="card">
    <h3>Inactive Patients (No Visit in 180+ Days)</h3>
    <table>
        <tr><th>Patient</th><th>Last Visit</th><th>Days Inactive</th></tr>
        <?php
        // SQL: patients inactive for 180+ days
        $result = mysqli_query($conn, "
            SELECT p.name,
                   MAX(v.visit_date) AS last_visit,
                   DATEDIFF(CURDATE(), MAX(v.visit_date)) AS days_inactive
            FROM patients p
            JOIN visits v ON p.patient_id = v.patient_id
            GROUP BY p.patient_id
            HAVING DATEDIFF(CURDATE(), MAX(v.visit_date)) >= 180
            ORDER BY days_inactive DESC
        ");
        while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['last_visit'] ?></td>
            <td><span class="badge badge-red"><?= $row['days_inactive'] ?> days</span></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- PATIENTS WITH NO VISITS -->
<div class="card">
    <h3>Patients With No Visits</h3>
    <table>
        <tr><th>Patient</th><th>Joined On</th><th>Phone</th></tr>
        <?php
        // SQL: LEFT JOIN, find patients with no visits
        $result = mysqli_query($conn, "
            SELECT p.name, p.join_date, p.phone
            FROM patients p
            LEFT JOIN visits v ON p.patient_id = v.patient_id
            WHERE v.visit_id IS NULL
        ");
        $count = mysqli_num_rows($result);
        if ($count == 0): ?>
            <tr><td colspan="3" style="color:#888">All patients have at least one visit.</td></tr>
        <?php else:
            while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['join_date'] ?></td>
            <td><?= $row['phone'] ?></td>
        </tr>
        <?php endwhile; endif; ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
