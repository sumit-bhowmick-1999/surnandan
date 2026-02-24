<?php
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$studentId = $_POST['student_id'] ?? null;
$field = $_POST['field'] ?? null;
$value = $_POST['value'] ?? null;
$subjectId = $_POST['subject_id'] ?? null;

if (!$studentId || !$field || $value === null) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit;
}

try {
    // Start transaction for data consistency
    $conn->begin_transaction();
    
    if ($field === 'subject') {
        if (!$subjectId) {
            echo json_encode(['success' => false, 'message' => 'Subject ID required']);
            exit;
        }
        
        $stmt = $conn->prepare("UPDATE student_subjects SET subject_name = ? WHERE id = ? AND student_id = ?");
        $stmt->bind_param("sii", $value, $subjectId, $studentId);
    } else {
        $allowedFields = ['student_name', 'guardian_name', 'semester', 'phone'];
        if (!in_array($field, $allowedFields)) {
            echo json_encode(['success' => false, 'message' => 'Invalid field']);
            exit;
        }
        
        $stmt = $conn->prepare("UPDATE students SET $field = ? WHERE id = ?");
        $stmt->bind_param("si", $value, $studentId);
    }
    
    if ($stmt->execute()) {
        $conn->commit();
        
        // Fetch the updated student data to ensure consistency
        if ($field !== 'subject') {
            $fetchStmt = $conn->prepare("SELECT student_name, guardian_name, semester, phone FROM students WHERE id = ?");
            $fetchStmt->bind_param("i", $studentId);
            $fetchStmt->execute();
            $result = $fetchStmt->get_result();
            $studentData = $result->fetch_assoc();
        }
        
        echo json_encode([
            'success' => true, 
            'message' => 'Update successful',
            'field' => $field,
            'student_id' => $studentId,
            'subject_id' => $subjectId,
            'updated_value' => $value
        ]);
    } else {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Database update failed: ' . $conn->error]);
    }
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}