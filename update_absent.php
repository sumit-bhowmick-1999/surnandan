<?php
include 'db.php'; // $conn

$sid   = (int)($_POST['sid'] ?? 0);
$subid = (int)($_POST['subid'] ?? 0);
$field = $_POST['field'] ?? '';
$value = trim($_POST['value'] ?? '');

$allowed = ['theory1','theory2','practical1','practical2','mp'];
if (!in_array($field, $allowed)) {
    echo json_encode(["success"=>false,"error"=>"Invalid field"]);
    exit;
}

// fetch current row
$stmt = $conn->prepare("SELECT theory1,theory2,practical1,practical2,mp,total,division,distinction 
                        FROM marks WHERE student_id=? AND subject_id=?");
$stmt->bind_param("ii", $sid, $subid);
$stmt->execute();
$res = $stmt->get_result();
if (!$res->num_rows) {
    echo json_encode(["success"=>false,"error"=>"No marks found"]);
    exit;
}
$row = $res->fetch_assoc();

// disallow update if current is NULL or 0
if ($row[$field] === null || $row[$field] === "0" || $row[$field] === 0) {
    echo json_encode(["success"=>false,"error"=>"This field is locked"]);
    exit;
}

// update value
$upd = $conn->prepare("UPDATE marks SET $field=? WHERE student_id=? AND subject_id=?");
$upd->bind_param("sii", $value, $sid, $subid);
$upd->execute();

// recalc division
$newRow = $row;
$newRow[$field] = $value;

// Check for 'A'
if (in_array("A", [$newRow['theory1'],$newRow['theory2'],$newRow['practical1'],$newRow['practical2'],$newRow['mp']])) {
    $division = "FAILED";
    $dist = "";
    $total = 0;
} else {
    $total = 0;
    foreach (['theory1','theory2','practical1','practical2','mp'] as $f) {
        if (is_numeric($newRow[$f])) $total += (int)$newRow[$f];
    }
    // simple logic, adapt if you have real rules
    if ($total >= 300) $division = "FIRST";
    elseif ($total >= 200) $division = "SECOND";
    elseif ($total >= 100) $division = "THIRD";
    else $division = "FAILED";

    $dist = ($total >= 350) ? "DISTINCTION" : "";
}

// update division/total/distinction
$upd2 = $conn->prepare("UPDATE marks SET total=?, division=?, distinction=? WHERE student_id=? AND subject_id=?");
$upd2->bind_param("issii", $total, $division, $dist, $sid, $subid);
$upd2->execute();

echo json_encode([
    "success"=>true,
    "total"=>$total,
    "division"=>$division,
    "distinction"=>$dist
]);
