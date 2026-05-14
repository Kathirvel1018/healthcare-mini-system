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

$error   = "";
$success = "";

// =============================================
// ✅ QUERY 1: Fetch current patient data
// Bind parameter: $id (integer)
// =============================================
$stmt = mysqli_prepare($conn, "SELECT * FROM patients WHERE patient_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result  = mysqli_stmt_get_result($stmt);
$patient = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$patient) {
    echo "<div class='alert alert-danger'>Patient not found.</div>";
    include '../includes/footer.php';
    exit;
}

// =============================================
// Handle form submission
// =============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Take form values — PHP only receives, does NOT calculate
    $name      = $_POST['name'];
    $dob       = $_POST['dob'];
    $join_date = $_POST['join_date'];
    $phone     = $_POST['phone'];
    $address   = $_POST['address'];

    // =============================================
    // ✅ QUERY 2: Validate DOB using SQL (not PHP)
    // Bind parameter: $dob (string)
    // =============================================
    $val_stmt = mysqli_prepare($conn, "SELECT (? < CURDATE()) AS dob_valid");

    mysqli_stmt_bind_param($val_stmt, "s", $dob);  // "s" = string type
    mysqli_stmt_execute($val_stmt);
    $val_result = mysqli_stmt_get_result($val_stmt);
    $check      = mysqli_fetch_assoc($val_result);
    mysqli_stmt_close($val_stmt);

    if (!$check['dob_valid']) {
        $error = "Date of birth cannot be today or in the future!";

    } elseif (empty($join_date)) {
        $error = "Join date is required!";

    } else {
        // =============================================
        // ✅ QUERY 3: Update patient using prepared statement
        // Bind parameters: name(s), dob(s), join_date(s),
        //                  phone(s), address(s), id(i)
        // =============================================
        $upd_stmt = mysqli_prepare($conn, "
            UPDATE patients
            SET name      = ?,
                dob       = ?,
                join_date = ?,
                phone     = ?,
                address   = ?
            WHERE patient_id = ?
        ");
        mysqli_stmt_bind_param(
            $upd_stmt,
            "sssssi",  
            $name,
            $dob,
            $join_date,
            $phone,
            $address,
            $id
        );
        mysqli_stmt_execute($upd_stmt);
        mysqli_stmt_close($upd_stmt);

        $success = "Patient updated successfully!";

        // =============================================
        // ✅ QUERY 4: Re-fetch updated data
        // Bind parameter: $id (integer)
        // =============================================
        $ref_stmt = mysqli_prepare($conn, "SELECT * FROM patients WHERE patient_id = ?");
        mysqli_stmt_bind_param($ref_stmt, "i", $id);
        mysqli_stmt_execute($ref_stmt);
        $ref_result = mysqli_stmt_get_result($ref_stmt);
        $patient    = mysqli_fetch_assoc($ref_result);
        mysqli_stmt_close($ref_stmt);
    }
}
?>

<h2>Edit Patient</h2>
<p class="mb-16">
    <a href="list.php" class="btn btn-secondary">← Back to List</a>
    &nbsp;
    <a href="view.php?id=<?= $id ?>" class="btn btn-primary">View Patient</a>
</p>

<?php if ($error):  ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<form method="POST" action="edit.php?id=<?= $id ?>">

    <label>Full Name</label>
    <input type="text" name="name"
           value="<?= htmlspecialchars($patient['name']) ?>" required>

    <label>Date of Birth</label>
    <input type="date" name="dob"
           value="<?= $patient['dob'] ?>" required>

    <label>Join Date</label>
    <input type="date" name="join_date"
           value="<?= $patient['join_date'] ?>" required>

    <label>Phone</label>
    <input type="text" name="phone"
           value="<?= htmlspecialchars($patient['phone']) ?>">

    <label>Address</label>
    <textarea name="address" rows="3"><?= htmlspecialchars($patient['address']) ?></textarea>

    <button type="submit" class="btn btn-success">Update Patient</button>
    &nbsp;
    <a href="view.php?id=<?= $id ?>" class="btn btn-secondary">Cancel</a>
</form>



<?php include '../includes/footer.php'; ?>
