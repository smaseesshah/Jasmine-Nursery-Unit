<?php
// fetch-patients.php

require_once 'db.php';

// Only join incubator equipment
$sql = "
SELECT 
  p.id,
  p.parent_name,
  ei.code AS incubator_code
FROM patients p
LEFT JOIN equipment ei ON p.incubator_id = ei.eq_id
WHERE p.discharge_date IS NULL
ORDER BY p.id
";

$res = mysqli_query($conn, $sql);

$patients = array();
while ($row = mysqli_fetch_assoc($res)) {
    $patients[] = $row;
}

mysqli_close($conn);

header('Content-Type: application/json');
echo json_encode($patients);
?>
