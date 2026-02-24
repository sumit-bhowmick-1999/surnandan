<?php
header('Content-Type: application/json');
include 'db.php'; // mysqli $conn

// ---------------- Helpers ----------------
function normalize_year($raw) {
    $s = strtoupper(trim($raw));
    $s = str_replace([' YEAR', ' YEARS'], '', $s);
    if (strpos($s, 'ADYA') !== false)   return 'ADYA';
    if (strpos($s, 'MADHYA') !== false) return 'MADHYA';
    if (strpos($s, 'PURNA') !== false)  return 'PURNA';

    if (strpos($s, '6 MONTH') !== false)  return '6 MONTH';
    if (strpos($s, 'ONE YEAR') !== false)  return 'ONE YEAR';   

    if (preg_match('/(8|EIGHT)/', $s)) return '8TH';
    if (preg_match('/(7|SEVEN)/', $s)) return '7TH';
    if (preg_match('/(6|SIX)/', $s))   return '6TH';
    if (preg_match('/(5|FIVE)/', $s))  return '5TH';
    if (preg_match('/(4|FOUR)/', $s))  return '4TH';
    if (preg_match('/(3|THREE)/', $s)) return '3RD';
    if (preg_match('/(2|TWO)/', $s))   return '2ND';
     // Only match "1" or "FIRST" as 1ST (not "ONE YEAR")
    if (preg_match('/(^1ST$|FIRST)/', $s)) return '1ST';
    return $s; // fallback
}

function get_year_rules($year) {
    $r = ['theory1'=>0,'theory2'=>0,'practical1'=>0,'practical2'=>0,'mp'=>0];
    switch ($year) {
        case 'ADYA':
        case 'MADHYA':
            $r['practical1'] = 100; break;
        case 'PURNA':
        case '6 MONTH':
        case 'ONE':
        case '1ST':
        case '2ND':
        case '3RD':
        case '4TH':
            $r['theory1'] = 100; $r['practical1'] = 100; break;
        case '5TH':
        case '6TH':
            $r['theory1']=100;$r['theory2']=100;$r['practical1']=100;$r['practical2']=100; break;
        case '7TH':
            $r['theory1']=100;$r['theory2']=100;$r['practical1']=100;$r['practical2']=100;$r['mp']=100; break;
        case '8TH':
            $r['practical1']=200;$r['practical2']=200;$r['mp']=100; break;
    }
    return [$r, array_sum($r)];
}

// ---------------- Create Table ----------------
$conn->query("
CREATE TABLE IF NOT EXISTS marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL DEFAULT 0,
    theory1 VARCHAR(11) DEFAULT NULL,
    theory2 VARCHAR(11) DEFAULT NULL,
    practical1 VARCHAR(11) DEFAULT NULL,
    practical2 VARCHAR(11) DEFAULT NULL,
    mp VARCHAR(55) DEFAULT NULL,
    total INT DEFAULT 0,
    division VARCHAR(20) DEFAULT NULL,
    distinction VARCHAR(20) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_student_subject (student_id, subject_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// ---------------- Read Input ----------------
$sid   = isset($_POST['sid'])   ? (int)$_POST['sid']   : 0;
$subid = isset($_POST['subid']) ? (int)$_POST['subid'] : 0;
$year  = isset($_POST['year'])  ? normalize_year($_POST['year']) : '';
$fields = isset($_POST['fields']) ? json_decode($_POST['fields'], true) : [];

if (!$sid || $year === '' || empty($fields)) {
    echo json_encode(['ok'=>false,'message'=>'Invalid parameters.']); exit;
}

list($rules, $max_total) = get_year_rules($year);

// Ensure row exists
$ins = $conn->prepare("INSERT IGNORE INTO marks (student_id, subject_id) VALUES (?,?)");

$ins->bind_param("ii", $sid, $subid);
$ins->execute();

// ---------------- Update all fields ----------------
$updateParts = [];
$params = [];
$types = '';

foreach ($fields as $field => $value) {
    if (!in_array($field, ['theory1','theory2','practical1','practical2','mp' ], true)) {
        continue;
    }
    
    // Check if this field is allowed for the year
    $cap = $rules[$field] ?? 0;
    if ($cap <= 0) {
        continue;
    }
    
    // Validate and clamp value
    if ($value === '' || $value === null) {
        $updateParts[] = "{$field} = NULL";
    } else {
        $v = (int)$value;
        if ($v > $cap) $v = $cap;
        $updateParts[] = "{$field} = ?";
        $params[] = $v;
        $types .= 'i';
    }
}



// Build and execute update query
if (!empty($updateParts)) {
    $sql = "UPDATE marks SET " . implode(', ', $updateParts) . " WHERE student_id = ? AND subject_id = ?";
    $st = $conn->prepare($sql);
    
    // Add student_id and subject_id to params
    $params[] = $sid;
    $params[] = $subid;
    $types .= 'ii';
    
    // Bind parameters
    $st->bind_param($types, ...$params);
    $st->execute();
}

// ---------------- Recalculate total ----------------
$sel = $conn->prepare("SELECT theory1,theory2,practical1,practical2,mp FROM marks WHERE student_id=? AND subject_id=?");
$sel->bind_param("ii", $sid, $subid);
$sel->execute();
$vals = $sel->get_result()->fetch_assoc() ?? ['theory1'=>0,'theory2'=>0,'practical1'=>0,'practical2'=>0,'mp'=>0];

$sum = 0;
foreach ($rules as $k=>$capv) {
    if ($capv > 0) {
        $sum += (int)($vals[$k] ?? 0);
    }
}

// Percentage & division
$percent = $max_total > 0 ? round(($sum / $max_total) * 100, 2) : 0.0;

$division = 'FAILED';
if ($percent >= 60) {
    $division = 'FIRST';
} elseif ($percent >= 45) {
    $division = 'SECOND';
} elseif ($percent >= 30) {
    $division = 'THIRD';
} else {
    $division = 'FAILED';
}

$distinction = ($percent >= 80) ? 'DISTINCTION' : null;

// Save derived fields
$up2 = $conn->prepare("UPDATE marks SET total=?, division=?, distinction=? WHERE student_id=? AND subject_id=?");
$up2->bind_param("issii", $sum, $division, $distinction, $sid, $subid);
$up2->execute();

// ---------------- Output ----------------
echo json_encode([
    'ok' => true,
    'total' => $sum,
    'percent' => $percent,
    'division' => $division,
    'distinction' => $distinction ?? '',
]);