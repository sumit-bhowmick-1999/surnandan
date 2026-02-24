<?php 
include "db.php"; // mysqli $conn

// ---------- normalize_year ----------
function normalize_year($raw) {
    $s = strtoupper(trim($raw));
    $s = str_replace([' YEAR', ' YEARS'], '', $s);
    if (strpos($s, 'ADYA') !== false)   return 'ADYA';
    if (strpos($s, 'MADHYA') !== false) return 'MADHYA';
    if (strpos($s, 'PURNA') !== false)  return 'PURNA';

    if (strpos($s, '6 MONTH') !== false)  return '6 MONTH';
    if (strpos($s, 'ONE YEAR') !== false) return 'ONE YEAR';

    if (preg_match('/(8|EIGHT)/', $s)) return '8TH';
    if (preg_match('/(7|SEVEN)/', $s)) return '7TH';
    if (preg_match('/(6|SIX)/', $s))   return '6TH';
    if (preg_match('/(5|FIVE)/', $s))  return '5TH';
    if (preg_match('/(4|FOUR)/', $s))  return '4TH';
    if (preg_match('/(3|THREE)/', $s)) return '3RD';
    if (preg_match('/(2|TWO)/', $s))   return '2ND';
    if (preg_match('/(^1ST$|FIRST)/', $s)) return '1ST';
    return $s;
}

// ---------- Get IDs ----------
$sid   = isset($_GET['sid']) ? intval($_GET['sid']) : 0;
$subid = isset($_GET['subid']) ? intval($_GET['subid']) : 0;

if (!$sid) { die("Invalid request."); }

// Fetch student & center
$stmt = $conn->prepare("
    SELECT s.*, c.center_name, c.center_code, c.exam_year, c.center_details
    FROM students s
    LEFT JOIN centers c ON s.center_id = c.id
    WHERE s.id = ?
");
$stmt->bind_param("i", $sid);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
if (!$student) { die("Student not found."); }

$semester_raw = $student['semester'] ?? '';
$nyear = normalize_year($semester_raw);

// Subject
$stmt2 = $conn->prepare("
    SELECT subject_name 
    FROM student_subjects 
    WHERE student_id = ?
");
$stmt2->bind_param("i", $sid);
$stmt2->execute();
$res = $stmt2->get_result();

if ($res->num_rows > 0) {
    $subjects = [];
    while ($row = $res->fetch_assoc()) {
        $subjects[] = $row['subject_name'];
    }
    $subject = implode(", ", $subjects); // if multiple subjects
} else {
    $subject = "ANKAN";
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>ADMIT OF ROLL <?= htmlspecialchars($student['roll'] ?? '-') ?></title>
<style>
body {
    margin:0;
    -webkit-print-color-adjust: exact !important; /* force bg print */
    print-color-adjust: exact !important;
    background:#fff;
}
.page {
    width: 210mm;       /* Full width of A4 Portrait */
    height: 99mm;       /* 1/3 of portrait height */
    margin: auto;
    position: relative;
    background: url('img/admit-bg1.jpg') no-repeat center top;
    background-size: 210mm 99mm; /* stretch background to fit */
}

/* Ensure printing is in portrait */
@media print {
    @page {
        size: A4 portrait;
        margin: 0;
    }
    .print-btn { display:none; }
    .page { margin:0; border:none; }
}



.field {
    position:absolute;
    font-size:14px;
    font-weight:bold;
    font-family: Arial, sans-serif;
    white-space:nowrap;
}

/* --- Position Adjustments (fine tune here) --- */
.roll     { top: 35mm; left: 43mm; }
.center   { top: 72.231mm; left: 40.746mm; }
.session  { top: 56.885mm; left: 152.929mm; }
.name     { top: 42.069mm; left: 60.06mm; }
.guardian { top: 49.742mm; left: 59.531mm; }
.subject  { top: 57mm; left: 35mm; }
.year     { top: 57mm; left: 107.95mm; }
.centre   { top: 64.823mm; left: 52.387mm; }
.dist     { top: 150mm; left: 60mm; }
.add      {top: 72.496mm; left: 86.519mm;}

.print-btn {
    margin:20px; padding:10px 20px; background:#1a237e; color:#fff;
    border:none; cursor:pointer; font-size:16px; border-radius:5px;
}
</style>
</head>
<body>
<button class="print-btn" onClick="window.print()">🖨️ Print Admit Card</button>

<div class="page">
     <div class="field roll"><?= htmlspecialchars($student['roll'] ?? '-') ?></div>
    <div class="field center"><?= htmlspecialchars($student['center_code']) ?></div>
    <div class="field session"><?= htmlspecialchars($student['exam_year']) ?></div>
    <div class="field name"><?= strtoupper($student['student_name']) ?></div>
    <div class="field guardian"><?= strtoupper($student['guardian_name']) ?></div>
    <div class="field subject"><?= strtoupper($subject) ?></div>
    <div class="field year"><?= htmlspecialchars($nyear) ?></div>
    <div class="field centre"><?= strtoupper($student['center_name']) ?></div>
   <div class="field add"></div>
   <span class="field add">
   <?= strtoupper($student['center_details']) ?></span></div>

</body>
</html>
