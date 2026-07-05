<?php
// fetch-equipment.php

require_once 'db.php';

$typeFilter = isset($_GET['type']) ? $_GET['type'] : '';
$typeSafe   = in_array($typeFilter, ['incubator', 'card', 'warmer']) ? $typeFilter : '';

$sql = "
  SELECT 
    e.code,
    e.type,
    p.id AS patient_id,
    p.parent_name
  FROM equipment e
  JOIN patients p
    ON (p.incubator_id = e.eq_id OR p.card_id = e.eq_id OR p.warmer_id = e.eq_id)
  WHERE p.discharge_date IS NULL
";

if ($typeSafe !== '') {
  $sql .= " AND e.type = '{$typeSafe}'";
}

$sql .= " ORDER BY e.type, e.code";

$res = mysqli_query($conn, $sql);

$results = [];
while ($row = mysqli_fetch_assoc($res)) {
  $results[] = $row;
}

mysqli_close($conn);

header('Content-Type: application/json');
echo json_encode($results);
?>
