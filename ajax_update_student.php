<?php
include 'db.php';

$sid   = $_POST['student_id'] ?? '';
$field = $_POST['field'] ?? '';
$value = $_POST['value'] ?? '';

$allowed = ['student_name','guardian_name','roll','semester','phone'];

if (!in_array($field, $allowed)) {
    exit;
}

$stmt = $conn->prepare("UPDATE students SET $field = ? WHERE id = ?");
$stmt->bind_param("si", $value, $sid);
$stmt->execute();
