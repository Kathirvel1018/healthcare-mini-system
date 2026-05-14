<?php
require_once '../config/db.php';
include '../includes/header.php';

$error = "";
$success = "";

// Pre-select patient if coming from view page
$preselected = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;

// Get all patients for dropdown
$patients = mysqli_query($conn, "SELECT patient_id, name FROM patients ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id      = (int)$_POST['patient_id'];
    $visit_date      = $_POST['visit_date'];
    $consult_fee     = (float)$_POST['consultation_fee'];
    $lab_fee         = (float)$_POST['lab_fee'];

    if (!$patient_id || !$visit_date) {
        $error = "Patient and visit date are required!";
    } else {
        // SQL calculates follow_up_due = visit_date + 7 days
        mysqli_query($conn, "
            INSERT INTO visits (patient_id, visit_date, consultation_fee, lab_fee, follow_up_due)
            VALUES (
                $patient_id,
                '$visit_date',
                $consult_fee,
                $lab_fee,
                DATE_ADD('$visit_date', INTERVAL 7 DAY)
            )
        ");
        $success = "Visit added! Follow-up scheduled for " . date('Y-m-d', strtotime($visit_date . ' +7 days'));
    }
}
?>

<h2>Add New Visit</h2>

<?php if ($error):  ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<form method="POST">
    <label>Select Patient</label>
    <select name="patient_id" required>
        <option value="">-- Select Patient --</option>
        <?php
        mysqli_data_seek($patients, 0);
        while ($p = mysqli_fetch_assoc($patients)):
        ?>
        <option value="<?= $p['patient_id'] ?>" <?= $preselected == $p['patient_id'] ? 'selected' : '' ?>>
            <?= $p['name'] ?>
        </option>
        <?php endwhile; ?>
    </select>

    <label>Visit Date</label>
    <input type="date" name="visit_date" value="<?= date('Y-m-d') ?>" required>

    <label>Consultation Fee (₹)</label>
    <input type="number" name="consultation_fee" step="0.01" placeholder="0.00" value="500">

    <label>Lab Fee (₹)</label>
    <input type="number" name="lab_fee" step="0.01" placeholder="0.00" value="0">

    <p style="font-size:13px; color:#888; margin-bottom:16px;">
        ℹ️ Follow-up date is auto-calculated by SQL as visit_date + 7 days
    </p>

    <button type="submit" class="btn btn-primary">Add Visit</button>
    &nbsp;
    <a href="list.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include '../includes/footer.php'; ?>
