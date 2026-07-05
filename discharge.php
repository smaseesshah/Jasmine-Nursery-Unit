<?php
// discharge.php

require_once 'db.php';

if (isset($_GET['patient_id'])) {
    $id = (int) $_GET['patient_id'];

    // Discharge and free equipment references
    $sql = "
      UPDATE patients SET
        discharge_date = NOW(),
        incubator_id   = NULL,
        card_id        = NULL,
        warmer_id      = NULL
      WHERE id = {$id}
    ";
    mysqli_query($conn, $sql);
    mysqli_close($conn);

    // Notify & redirect
    echo "<script>
            alert('Patient ID {$id} has been discharged.');
            window.location = 'dashboard.html';
          </script>";
}
?>
