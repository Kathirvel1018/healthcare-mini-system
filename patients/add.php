<?php
require_once '../config/db.php';
include '../includes/header.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name      = mysqli_real_escape_string($conn, $_POST['name']);
    $dob       = $_POST['dob'];
    $join_date = $_POST['join_date'];
    $phone     = mysqli_real_escape_string($conn, $_POST['phone']);
    $address   = mysqli_real_escape_string($conn, $_POST['address']);

    // Validation using SQL: DOB must not be in future
    $check = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT
            ('$dob' < CURDATE()) AS dob_valid,
            ('$join_date' != '')  AS join_valid
    "));

    if (!$check['dob_valid']) {
        $error = "Date of birth cannot be today or in the future!";
    } elseif (!$join_date) {
        $error = "Join date is required!";
    } else {
        mysqli_query($conn, "
            INSERT INTO patients (name, dob, join_date, phone, address)
            VALUES ('$name', '$dob', '$join_date', '$phone', '$address')
        ");
        $success = "Patient added successfully!";
    }
}
?>

<h2>Add New Patient</h2>

<?php if ($error):  ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<form method="POST">
    <label>Full Name</label>
    <input type="text" name="name" placeholder="Enter patient name" required>

    <label>Date of Birth</label>
    <input type="date" name="dob" required>

    <label>Join Date</label>
    <input type="date" name="join_date" required>

    <label>Phone</label>
    <input type="text" name="phone" placeholder="10-digit phone number">

    <label>Address</label>
    <textarea name="address" rows="3" placeholder="Enter address"></textarea>

    <button type="submit" class="btn btn-primary">Add Patient</button>
    &nbsp;
    <a href="list.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include '../includes/footer.php'; ?>
