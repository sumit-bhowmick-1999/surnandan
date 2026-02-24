<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false]);
    exit;
}

include 'db.php';

if (!isset($_POST['student_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$sid = intval($_POST['student_id']);

$conn->begin_transaction();

try {

    // Delete marks
    $stmt = $conn->prepare("DELETE FROM marks WHERE student_id = ?");
    $stmt->bind_param("i", $sid);
    $stmt->execute();

    // Delete subjects
    $stmt = $conn->prepare("DELETE FROM student_subjects WHERE student_id = ?");
    $stmt->bind_param("i", $sid);
    $stmt->execute();

    // Delete student
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $sid);
    $stmt->execute();

    $conn->commit();

    echo json_encode(['success' => true]);

} catch (Exception $e) {

    $conn->rollback();
    echo json_encode(['success' => false]);
}
