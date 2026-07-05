<?php
// fee.php

require_once 'db.php';

$pid = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;

// Fetch patient info
$sql = "
  SELECT
    p.id,
    p.parent_name,
    p.contact_number,
    p.dob,
    p.sex,
    p.admit_date
  FROM patients p
  WHERE p.id = {$pid}
  LIMIT 1
";
$res = mysqli_query($conn, $sql);
if (! $res || ! $patient = mysqli_fetch_assoc($res)) {
    die('Patient not found');
}
mysqli_close($conn);

// Format dates
$admit = date('d/m/Y', strtotime($patient['admit_date']));
$disch = date('d/m/Y');             // discharge = today
$today = $disch;

// Calculate age at discharge (months & days)
$dob   = new DateTime($patient['dob']);
$disc  = new DateTime();            // now
$diff  = $dob->diff($disc);
$age   = $diff->m . ' month' . ($diff->m==1?'':'s')
       . ' ' . $diff->d . ' day' . ($diff->d==1?'':'s');
?>
<!DOCTYPE html>
<html>
<head>
  <title>Fee Slip - JASMINE NURSERY UNIT</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .fee-header { margin-bottom:15px; }
    .fee-form { width:100%; border-collapse:collapse; font-size:0.95em; }
    .fee-form td { padding:6px; vertical-align: top; }
    .fee-form .label { font-weight:bold; width:160px; }
    .fee-form .field { border-bottom:1px solid #444; }
    .fee-form .wide { width:300px; }
    .totals { margin-top:20px; font-size:1em; }
    .totals .label { display:inline-block; width:180px; font-weight:bold; }
    .signature { margin-top:40px; text-align:right; }
  </style>
</head>
<body>
  <!-- Header -->
  <table class="fee-header" width="100%">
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

  <!-- Fee Details -->
  <table class="fee-form">
    <tr>
      <td class="label">Patient ID</td>
      <td class="field wide"><?php echo $patient['id']; ?></td>
    </tr>
    <tr>
      <td class="label">Parent/Guardian (S/O / D/O)</td>
      <td class="field wide"><?php echo htmlspecialchars($patient['parent_name']); ?></td>
    </tr>
    <tr>
      <td class="label">Contact No</td>
      <td class="field wide"><?php echo htmlspecialchars($patient['contact_number']); ?></td>
    </tr>
    <tr>
      <td class="label">Sex</td>
      <td class="field wide"><?php echo $patient['sex']; ?></td>
    </tr>
    <tr>
      <td class="label">Age at Discharge</td>
      <td class="field wide"><?php echo $age; ?></td>
    </tr>
    <tr>
      <td class="label">Weight at Discharge (kg)</td>
      <td class="field wide">&nbsp;</td>
    </tr>
    <tr>
      <td class="label">Date of Admission</td>
      <td class="field wide"><?php echo $admit; ?></td>
    </tr>
    <tr>
      <td class="label">Date of Discharge</td>
      <td class="field wide"><?php echo $disch; ?></td>
    </tr>
  </table>

  <!-- Charges -->
  <div class="totals">
    <div><span class="label">Nursery Charges:</span> __________</div>
    <div><span class="label">Oxygen Charges:</span> __________</div>
    <div><span class="label">Total =</span> ________________</div>
    <div><span class="label">Discount =</span> ______________</div>
    <div><span class="label">Paid Total Amount =</span> ______</div>
  </div>

  <!-- Signature -->
  <div class="signature">
    ___________________________<br>
    Signature
  </div>
</body>
</html>
