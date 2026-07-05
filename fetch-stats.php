<?php
// fetch-stats.php

require_once 'db.php';

// Get total admitted (not discharged)
$sql1 = "SELECT COUNT(*) AS total FROM patients WHERE discharge_date IS NULL";
$res1 = mysqli_query($conn, $sql1);
$total = (int) mysqli_fetch_assoc($res1)['total'];

// Get incubator usage
$sql2 = "SELECT COUNT(*) AS cnt FROM patients WHERE incubator_id IS NOT NULL AND discharge_date IS NULL";
$inc = (int) mysqli_fetch_assoc(mysqli_query($conn, $sql2))['cnt'];

// Get card usage
$sql3 = "SELECT COUNT(*) AS cnt FROM patients WHERE card_id IS NOT NULL AND discharge_date IS NULL";
$card = (int) mysqli_fetch_assoc(mysqli_query($conn, $sql3))['cnt'];

// Get warmer usage
$sql4 = "SELECT COUNT(*) AS cnt FROM patients WHERE warmer_id IS NOT NULL AND discharge_date IS NULL";
$warm = (int) mysqli_fetch_assoc(mysqli_query($conn, $sql4))['cnt'];

mysqli_close($conn);

// Return all stats as JSON
header('Content-Type: application/json');
echo json_encode([
  'total_patients'    => $total,
  'incubators_in_use' => $inc,
  'cards_in_use'      => $card,
  'warmer_in_use'     => ($warm > 0)
]);
?>
