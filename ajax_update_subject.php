<?php
include 'db.php';

$sid     = $_POST['student_id'] ?? '';
$subject = $_POST['subject'] ?? '';

$stmt = $conn->prepare("
    UPDATE student_subjects
    SET subject_name = ?
    WHERE student_id = ?
    LIMIT 1
");
$stmt->bind_param("si", $subject, $sid);
$stmt->execute();
