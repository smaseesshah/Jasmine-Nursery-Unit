<?php
// submit-admit.php

require_once 'db.php';

// Round-robin equipment assignment
function get_next_eq($conn, $type, $count, $total) {
    $sql = "SELECT COUNT(*) AS cnt FROM patients WHERE {$type}_id IS NOT NULL";
    $res = mysqli_query($conn, $sql);
    $used = (int) mysqli_fetch_assoc($res)['cnt'];
    $idx  = $used % $total;

    $sql2 = "SELECT eq_id FROM equipment
             WHERE type='{$type}'
             ORDER BY code
             LIMIT {$idx},1";
    $r2 = mysqli_query($conn, $sql2);
    return (int) mysqli_fetch_assoc($r2)['eq_id'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pname   = $_POST['parent_name'];
    $dob     = $_POST['dob'];
    $sex     = $_POST['sex'];
    $w       = $_POST['weight'];
    $dr      = $_POST['dr_name'];
    $ward    = $_POST['ward_no'];
    $contact = $_POST['contact_number'];
    $notes   = $_POST['additional_info'];
    $eqs     = $_POST['equipment'];

    // Assign equipment
    $inc_id  = in_array('incubator', $eqs) ? get_next_eq($conn, 'incubator', 0, 10) : null;
    $card_id = in_array('card', $eqs)      ? get_next_eq($conn, 'card', 0, 8)      : null;
    $warm_id = in_array('warmer', $eqs)    ? get_next_eq($conn, 'warmer', 0, 1)    : null;

    // Pre-set equipment values for SQL
    $inc  = $inc_id === null ? 'NULL' : $inc_id;
    $card = $card_id === null ? 'NULL' : $card_id;
    $warm = $warm_id === null ? 'NULL' : $warm_id;

    // Insert query
    $sql = "INSERT INTO patients
            (parent_name, dob, sex, weight_kg, dr_name, ward_no, contact_number, additional_info, incubator_id, card_id, warmer_id)
            VALUES (
              '$pname', '$dob', '$sex', $w, '$dr', '$ward', '$contact', '$notes',
              $inc, $card, $warm
            )";

    mysqli_query($conn, $sql);
    $newId = mysqli_insert_id($conn);

    mysqli_close($conn);

    echo "<script>alert('New Patient ID: {$newId}');";
    echo "window.location='index.html';</script>";
}
?>
