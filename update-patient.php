<?php
// update-patient.php

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect & sanitize input
    $id       = (int) $_POST['patient_id'];
    $pname    = htmlspecialchars(trim($_POST['parent_name']));
    $dob      = $_POST['dob'];
    $sex      = $_POST['sex'];
    $weight   = floatval($_POST['weight']);
    $dr       = htmlspecialchars(trim($_POST['dr_name']));
    $ward     = htmlspecialchars(trim($_POST['ward_no']));
    $contact  = htmlspecialchars(trim($_POST['contact_number']));
    $notes    = htmlspecialchars(trim($_POST['additional_info'] ?? ''));

    // Prepare SQL to update patient data
    $stmt = mysqli_prepare($conn,
      "UPDATE patients SET
         parent_name     = ?,
         dob             = ?,
         sex             = ?,
         weight_kg       = ?,
         dr_name         = ?,
         ward_no         = ?,
         contact_number  = ?,
         additional_info = ?
       WHERE id = ?"
    );

    // Bind 9 values: 7 strings, 1 double, 1 int
    mysqli_stmt_bind_param($stmt, 'sssdssssi',
      $pname, $dob, $sex, $weight,
      $dr, $ward, $contact, $notes,
      $id
    );

    // Execute & clean up
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Confirm & return to profile
    echo "<script>
            alert('Patient ID {$id} updated successfully.');
            window.location = 'profile.html?patient_id={$id}';
          </script>";
}
?>
