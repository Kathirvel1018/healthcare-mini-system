<?php
require_once '../config/db.php';
include '../includes/header.php';

// Get patient ID from URL safely
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo "<div class='alert alert-danger'>Invalid patient ID.</div>";
    include '../includes/footer.php';
    exit;
}

// =============================================
// ✅ QUERY 1: Patient details + SQL calculations
// Bind parameter: $id (integer)
// =============================================
$stmt = mysqli_prepare($conn, "
    SELECT
        p.*,
        TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS age_years,
        CONCAT(
            TIMESTAMPDIFF(YEAR, p.dob, CURDATE()), ' yrs ',
            TIMESTAMPDIFF(MONTH, p.dob, CURDATE()) MOD 12, ' mo'
        ) AS full_age,
        DATEDIFF(CURDATE(), MAX(v.visit_date))  AS days_since_last_visit,
        MAX(v.visit_date)                        AS last_visit_date,
        MAX(v.follow_up_due)                     AS next_followup,
        CASE
            WHEN MAX(v.follow_up_due) < CURDATE() THEN 'Yes'
            ELSE 'No'
        END AS is_overdue
    FROM patients p
    LEFT JOIN visits v ON p.patient_id = v.patient_id
    WHERE p.patient_id = ?
    GROUP BY p.patient_id
");
mysqli_stmt_bind_param($stmt, "i", $id);  // "i" = integer type
mysqli_stmt_execute($stmt);
$result  = mysqli_stmt_get_result($stmt);
$patient = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$patient) {
    echo "<div class='alert alert-danger'>Patient not found.</div>";
    include '../includes/footer.php';
    exit;
}
?>

<h2>Patient Details: <?= htmlspecialchars($patient['name']) ?></h2>
<p class="mb-16">
    <a href="list.php" class="btn btn-secondary">← Back to List</a>
    &nbsp;
    <a href="../visits/add.php?patient_id=<?= $id ?>" class="btn btn-primary">+ Add Visit</a>
    &nbsp;
    <a href="edit.php?id=<?= $id ?>" class="btn btn-success">Edit Patient</a>
</p>

<!-- Personal Info Card -->
<div class="card">
    <h3>Personal Information</h3>
    <table>
        <tr><td><strong>Name</strong></td>        <td><?= htmlspecialchars($patient['name']) ?></td></tr>
        <tr><td><strong>Date of Birth</strong></td><td><?= $patient['dob'] ?></td></tr>
        <tr><td><strong>Age</strong></td>          <td><?= $patient['full_age'] ?></td></tr>
        <tr><td><strong>Joined On</strong></td>    <td><?= $patient['join_date'] ?></td></tr>
        <tr><td><strong>Phone</strong></td>        <td><?= htmlspecialchars($patient['phone']) ?></td></tr>
        <tr><td><strong>Address</strong></td>      <td><?= htmlspecialchars($patient['address']) ?></td></tr>
    </table>
</div>

<!-- Visit Summary Card -->
<div class="card">
    <h3>Visit Summary <small style="color:#888; font-size:13px;">(All calculated by SQL)</small></h3>
    <table>
        <tr>
            <td><strong>Last Visit Date</strong></td>
            <td><?= $patient['last_visit_date'] ?? 'No visits yet' ?></td>
        </tr>
        <tr>
            <td><strong>Days Since Last Visit</strong></td>
            <td>
                <?= $patient['days_since_last_visit'] !== null
                    ? $patient['days_since_last_visit'] . ' days'
                    : 'N/A' ?>
            </td>
        </tr>
        <tr>
            <td><strong>Next Follow-up Due</strong></td>
            <td><?= $patient['next_followup'] ?? 'N/A' ?></td>
        </tr>
        <tr>
            <td><strong>Follow-up Overdue?</strong></td>
            <td>
                <?php if ($patient['next_followup']): ?>
                    <span class="badge <?= $patient['is_overdue'] == 'Yes' ? 'badge-red' : 'badge-green' ?>">
                        <?= $patient['is_overdue'] == 'Yes' ? '⚠️ Yes - Overdue' : '✅ No' ?>
                    </span>
                <?php else: ?>
                    N/A
                <?php endif; ?>
            </td>
        </tr>
    </table>
</div>

<!-- Visit History Card -->
<div class="card">
    <h3>Visit History</h3>

    <?php
    // =============================================
    // ✅ QUERY 2: Visit history summary stats
    // Bind parameter: $id (integer)
    // =============================================
    $stmt2 = mysqli_prepare($conn, "
        SELECT
            COUNT(*)        AS total_visits,
            MIN(visit_date) AS first_visit,
            MAX(visit_date) AS last_visit,
            DATEDIFF(MAX(visit_date), MIN(visit_date)) AS days_span
        FROM visits
        WHERE patient_id = ?
    ");
    mysqli_stmt_bind_param($stmt2, "i", $id);
    mysqli_stmt_execute($stmt2);
    $result2       = mysqli_stmt_get_result($stmt2);
    $history_stats = mysqli_fetch_assoc($result2);
    mysqli_stmt_close($stmt2);
    ?>

    <p style="margin-bottom:12px">
        <strong>Total Visits:</strong> <?= $history_stats['total_visits'] ?> &nbsp;|&nbsp;
        <strong>First Visit:</strong> <?= $history_stats['first_visit'] ?? 'N/A' ?> &nbsp;|&nbsp;
        <strong>Days Between First &amp; Last:</strong> <?= $history_stats['days_span'] ?? '0' ?> days
    </p>

    <table>
        <tr>
            <th>Visit Date</th>
            <th>Consultation Fee</th>
            <th>Lab Fee</th>
            <th>Total</th>
            <th>Follow-up Due</th>
            <th>Days Ago</th>
        </tr>
        <?php
        // =============================================
        // ✅ QUERY 3: All visit rows for this patient
        // Bind parameter: $id (integer)
        // =============================================
        $stmt3 = mysqli_prepare($conn, "
            SELECT *,
                   DATEDIFF(CURDATE(), visit_date) AS days_ago,
                   (consultation_fee + lab_fee)    AS total_fee
            FROM visits
            WHERE patient_id = ?
            ORDER BY visit_date DESC
        ");
        mysqli_stmt_bind_param($stmt3, "i", $id);
        mysqli_stmt_execute($stmt3);
        $visits = mysqli_stmt_get_result($stmt3);
        mysqli_stmt_close($stmt3);

        while ($v = mysqli_fetch_assoc($visits)):
        ?>
        <tr>
            <td><?= $v['visit_date'] ?></td>
            <td>₹<?= $v['consultation_fee'] ?></td>
            <td>₹<?= $v['lab_fee'] ?></td>
            <td>₹<?= $v['total_fee'] ?></td>
            <td><?= $v['follow_up_due'] ?></td>
            <td><span class="badge badge-blue"><?= $v['days_ago'] ?> days ago</span></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>