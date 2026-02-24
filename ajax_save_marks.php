<?php
include 'db.php';

$sid   = intval($_POST['student_id']);
$field = $_POST['field'];
$value = strtoupper(trim($_POST['value']));
$year  = strtoupper(trim($_POST['year']));

$allowed = ['theory1','theory2','practical1','practical2','mp'];
if (!in_array($field, $allowed)) {
    exit;
}

/* ================= SAVE MARK ================= */
$stmt = $conn->prepare("
    INSERT INTO marks (student_id, $field)
    VALUES (?, ?)
    ON DUPLICATE KEY UPDATE $field = VALUES($field)
");
$stmt->bind_param("is", $sid, $value);
$stmt->execute();

/* ================= FETCH MARKS ================= */
$m = $conn->query("
    SELECT theory1, theory2, practical1, practical2, mp
    FROM marks WHERE student_id = $sid
")->fetch_assoc();

/* ================= YEAR RULES ================= */
$rules = [
    'ADYA'      => ['practical1'=>100],
    'MADHYA'    => ['practical1'=>100],

    'PURNA'     => ['theory1'=>100,'practical1'=>100],
    '6 MONTH'   => ['theory1'=>100,'practical1'=>100],
    'ONE YEAR'  => ['theory1'=>100,'practical1'=>100],
    '1ST YEAR'  => ['theory1'=>100,'practical1'=>100],
    '2ND YEAR'  => ['theory1'=>100,'practical1'=>100],
    '3RD YEAR'  => ['theory1'=>100,'practical1'=>100],
    '4TH YEAR'  => ['theory1'=>100,'practical1'=>100],

    '5TH YEAR'  => ['theory1'=>100,'theory2'=>100,'practical1'=>100,'practical2'=>100],
    '6TH YEAR'  => ['theory1'=>100,'theory2'=>100,'practical1'=>100,'practical2'=>100],
    '7TH YEAR'  => ['theory1'=>100,'theory2'=>100,'practical1'=>100,'practical2'=>100,'mp'=>100],
    '8TH YEAR'  => ['practical1'=>200,'practical2'=>200,'mp'=>100],
];

$enabled = $rules[$year] ?? [];

/* ================= EMPTY RESET LOGIC ================= */
/*
   If ALL enabled fields are empty strings,
   reset total/division/distinction to "-"
*/
$allEmpty = true;

foreach ($enabled as $f => $max) {
    if (isset($m[$f]) && $m[$f] !== '') {
        $allEmpty = false;
        break;
    }
}

if ($allEmpty) {
    $upd = $conn->prepare("
        UPDATE marks SET total=NULL, division=NULL, distinction=NULL WHERE student_id=?
    ");
    $upd->bind_param("i", $sid);
    $upd->execute();

    echo json_encode([
        'success'      => true,
        'total'        => '-',
        'division'     => '-',
        'distinction'  => '-'
    ]);
    exit;
}

/* ================= CALCULATION ================= */
$total      = 0;
$maxTotal   = 0;
$hasAbsent  = false;

foreach ($enabled as $f => $max) {
    $maxTotal += $max;

    if ($m[$f] === 'A') {
        $hasAbsent = true;
    } elseif ($m[$f] !== '') {
        $total += (int)$m[$f];
    }
}

$percent = $maxTotal > 0 ? ($total / $maxTotal) * 100 : 0;

/* ================= DIVISION ================= */
if ($hasAbsent) {
    $division = 'FAILED';
} elseif ($percent >= 60) {
    $division = 'FIRST';
} elseif ($percent >= 45) {
    $division = 'SECOND';
} elseif ($percent >= 30) {
    $division = 'THIRD';
} else {
    $division = 'FAILED';
}

/* ================= DISTINCTION ================= */
$distinction = (!$hasAbsent && $percent >= 80) ? 'DISTINCTION' : '-';

/* ================= UPDATE RESULT ================= */
$upd = $conn->prepare("
    UPDATE marks SET total=?, division=?, distinction=? WHERE student_id=?
");
$upd->bind_param("issi", $total, $division, $distinction, $sid);
$upd->execute();

/* ================= RESPONSE ================= */
echo json_encode([
    'success'      => true,
    'total'        => $total,
    'division'     => $division,
    'distinction'  => $distinction
]);
