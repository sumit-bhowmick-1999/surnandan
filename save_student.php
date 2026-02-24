<?php
$data = json_decode(file_get_contents("php://input"), true);

$sid   = $data['sid'];
$field = $data['field'];
$value = $data['value'];

$stmt = $pdo->prepare("UPDATE students SET $field = ? WHERE id = ?");
$stmt->execute([$value, $sid]);
