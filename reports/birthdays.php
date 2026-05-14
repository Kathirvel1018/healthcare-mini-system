<?php
require_once '../config/db.php';
include '../includes/header.php';
?>

<h2>🎂 Birthday Report</h2>

<!-- BIRTHDAYS IN NEXT 30 DAYS -->
<div class="card">
    <h3>Birthdays in Next 30 Days</h3>
    <table>
        <tr><th>Patient</th><th>Date of Birth</th><th>Birthday This Year</th><th>Days Left</th><th>Turning Age</th></tr>
        <?php
        // SQL: patients with birthday in next 30 days (handles Dec → Jan wrap)
        $result = mysqli_query($conn, "
            SELECT
                name,
                dob,
                DATE_FORMAT(dob, '%M %d') AS birthday_display,
                TIMESTAMPDIFF(YEAR, dob, CURDATE()) AS current_age,
                TIMESTAMPDIFF(YEAR, dob, CURDATE()) + 1 AS turning_age,
                DATEDIFF(
                    DATE(CONCAT(YEAR(CURDATE()), '-', MONTH(dob), '-', DAY(dob))),
                    CURDATE()
                ) AS days_left
            FROM patients
            WHERE DAYOFYEAR(DATE(CONCAT(YEAR(CURDATE()), '-', MONTH(dob), '-', DAY(dob))))
                  BETWEEN DAYOFYEAR(CURDATE()) AND DAYOFYEAR(DATE_ADD(CURDATE(), INTERVAL 30 DAY))
            ORDER BY MONTH(dob), DAY(dob)
        ");
        $count = mysqli_num_rows($result);
        if ($count == 0): ?>
            <tr><td colspan="5" style="color:#888">No birthdays in next 30 days.</td></tr>
        <?php else:
            while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['dob'] ?></td>
            <td><?= $row['birthday_display'] ?></td>
            <td><span class="badge badge-blue"><?= $row['days_left'] ?> days</span></td>
            <td><?= $row['turning_age'] ?></td>
        </tr>
        <?php endwhile; endif; ?>
    </table>
</div>

<!-- PATIENTS TURNING 40, 50 OR 60 THIS YEAR -->
<div class="card">
    <h3>Patients Turning 40, 50, or 60 This Year</h3>
    <table>
        <tr><th>Patient</th><th>Date of Birth</th><th>Turning Age</th><th>Birthday</th></tr>
        <?php
        // SQL: filter patients turning specific ages this year
        $result = mysqli_query($conn, "
            SELECT
                name,
                dob,
                TIMESTAMPDIFF(YEAR, dob, CURDATE()) + 1 AS turning_age,
                DATE_FORMAT(dob, '%M %d') AS birthday_display
            FROM patients
            WHERE (YEAR(CURDATE()) - YEAR(dob)) IN (40, 50, 60)
            ORDER BY MONTH(dob), DAY(dob)
        ");
        $count = mysqli_num_rows($result);
        if ($count == 0): ?>
            <tr><td colspan="4" style="color:#888">No patients turning 40, 50, or 60 this year.</td></tr>
        <?php else:
            while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['dob'] ?></td>
            <td><span class="badge badge-blue"><?= $row['turning_age'] ?></span></td>
            <td><?= $row['birthday_display'] ?></td>
        </tr>
        <?php endwhile; endif; ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
