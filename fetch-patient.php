<?php
// fetch-patient.php

require_once 'db.php';

$pid = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;

// Fetch patient details and equipment codes
$sql = "
  SELECT
    p.id, p.parent_name, p.dob, p.sex, p.weight_kg,
    p.dr_name, p.ward_no, p.contact_number, p.additional_info,
    DATE_FORMAT(p.admit_date, '%Y-%m-%d %H:%i:%s')   AS admit_date,
    IFNULL(DATE_FORMAT(p.discharge_date, '%Y-%m-%d %H:%i:%s'), NULL) AS discharge_date,
    ei.code AS incubator_code,
    ec.code AS card_code,
    ew.code AS warmer_code
  FROM patients p
  LEFT JOIN equipment ei ON p.incubator_id = ei.eq_id
  LEFT JOIN equipment ec ON p.card_id      = ec.eq_id
  LEFT JOIN equipment ew ON p.warmer_id    = ew.eq_id
  WHERE p.id = {$pid}
  LIMIT 1
";
$res = mysqli_query($conn, $sql);

if ($res && $row = mysqli_fetch_assoc($res)) {
    header('Content-Type: application/json');
    echo json_encode($row);
} else {
    header('HTTP/1.1 404 Not Found');
    echo json_encode(['error' => 'Patient not found']);
}

mysqli_close($conn);
?>
