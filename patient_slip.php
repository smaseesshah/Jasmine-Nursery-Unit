<?php
// patient_slip.php

require_once 'db.php';

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Validate patient_id properly
if (!isset($_GET['patient_id']) || !ctype_digit($_GET['patient_id'])) {
    http_response_code(400);
    die('Invalid patient ID');
}

$pid = (int) $_GET['patient_id'];

if ($pid <= 0) {
    http_response_code(400);
    die('Invalid patient ID');
}

// Prepared statement to prevent SQL injection
$sql = "
  SELECT
    p.id,
    p.parent_name,
    p.contact_number,
    p.dob,
    p.admit_date AS admit_raw,
    DATE_FORMAT(p.admit_date, '%d/%m/%Y') AS admit_date,
    IFNULL(DATE_FORMAT(p.discharge_date, '%d/%m/%Y'), '') AS discharge_date,
    p.sex,
    p.weight_kg,
    p.dr_name,
    p.ward_no,
    ei.code AS incubator_code,
    ec.code AS card_code,
    ew.code AS warmer_code,
    p.additional_info
  FROM patients p
  LEFT JOIN equipment ei ON p.incubator_id = ei.eq_id
  LEFT JOIN equipment ec ON p.card_id      = ec.eq_id
  LEFT JOIN equipment ew ON p.warmer_id    = ew.eq_id
  WHERE p.id = ?
  LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    http_response_code(500);
    die('Database error');
}

mysqli_stmt_bind_param($stmt, "i", $pid);
mysqli_stmt_execute($stmt);

$res = mysqli_stmt_get_result($stmt);

if (!$res || !($patient = mysqli_fetch_assoc($res))) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    http_response_code(404);
    die('Patient not found');
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

// Calculate age at admit date in months & days
try {
    $dob   = new DateTime($patient['dob']);
    $admit = new DateTime($patient['admit_raw']);
    $diff  = $dob->diff($admit);

    $ageStr = $diff->m . ' month' . ($diff->m == 1 ? '' : 's')
            . ' ' . $diff->d . ' day' . ($diff->d == 1 ? '' : 's');
} catch (Exception $e) {
    $ageStr = 'N/A';
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Treatment Slip - JASMINE NURSERY UNIT</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Slip-specific styles */
    .slip-header, .slip-footer { margin-bottom: 10px; }
    .slip-form { width: 100%; border-collapse: collapse; margin-bottom:15px; }
    .slip-form td { padding: 4px 6px; font-size: 0.95em; vertical-align: top; }
    .slip-form .label { font-weight: bold; width: 130px; }
    .slip-form .field { border-bottom: 1px solid #444; }
    .treatment-table {
      width: 100%; border: 1px solid #444; border-collapse: collapse;
      margin-top: 12px; font-size:0.85em;
    }
    .treatment-table th, .treatment-table td {
      border: 1px solid #444; padding: 4px; text-align: center;
    }
    .treatment-table th { background-color: #ddd; }
  </style>
</head>
<body>
  <!-- Header -->
  <table class="slip-header" width="100%">
    <tr>
      <td width="80">
        <a href="index.html">
          <img src="logo.png" alt="Logo" width="80" height="80">
        </a>
      </td>
      <td align="center">
        <h2>JASMINE NURSERY UNIT</h2>
        <div>Opp: DHQ Hospital Timergara</div>
      </td>
      <td width="80"></td>
    </tr>
  </table>

  <!-- Patient Info -->
  <table class="slip-form">
    <tr>
      <td class="label">Name (S/O D/O)</td>
      <td class="field"><?php echo e($patient['parent_name']); ?></td>
      <td class="label">Mob</td>
      <td class="field"><?php echo e($patient['contact_number']); ?></td>
    </tr>
    <tr>
      <td class="label">DOA</td>
      <td class="field"><?php echo e($patient['admit_date']); ?></td>
      <td class="label">NICU/Ward No</td>
      <td class="field"><?php echo e($patient['ward_no']); ?></td>
    </tr>
    <tr>
      <td class="label">Age</td>
      <td class="field"><?php echo e($ageStr); ?></td>
      <td class="label">Sex</td>
      <td class="field"><?php echo e($patient['sex']); ?></td>
    </tr>
    <tr>
      <td class="label">Dr Name</td>
      <td class="field"><?php echo e($patient['dr_name']); ?></td>
      <td class="label">Date</td>
      <td class="field"><?php echo e(date('d/m/Y')); ?></td>
    </tr>
    <tr>
      <td class="label">Weight (kg)</td>
      <td class="field"><?php echo e($patient['weight_kg']); ?></td>
      <td class="label">Equipment</td>
      <td class="field">
        Inc: <?php echo e($patient['incubator_code'] ?: 'N/A'); ?><br>
        Card: <?php echo e($patient['card_code'] ?: 'N/A'); ?><br>
        Warm: <?php echo e($patient['warmer_code'] ?: 'N/A'); ?>
      </td>
    </tr>
  </table>

  <!-- Treatment & Advice Table -->
  <table class="treatment-table">
    <tr>
      <th rowspan="2">Date Rx<br>Started</th>
      <th rowspan="2">Medicine & Advice</th>
      <th rowspan="2">Route<br>(oral/IM/IV)</th>
      <th rowspan="2">Time</th>
      <th colspan="5">Date & Sign of Nurse</th>
    </tr>
    <tr>
      <th>AM</th><th>AM</th><th>PM</th><th>PM</th><th>PM</th>
    </tr>
    <?php for ($i = 0; $i < 17; $i++): ?>
    <tr>
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
      <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
    </tr>
    <?php endfor; ?>
  </table>

  <!-- Signatures -->
  <div style="margin-top:20px; text-align:center; font-size:0.9em;">
    ____________________________&nbsp;&nbsp;&nbsp;&nbsp;____________________________<br>
    Doctor’s Signature&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nurse’s Signature
  </div>
</body>
</html>
