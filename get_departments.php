<?php
require_once 'includes/config.php';

$school_id = $_GET['school_id'] ?? 0;

$stmt = $pdo->prepare("SELECT id, name FROM departments WHERE school_id = ? ORDER BY name");
$stmt->execute([$school_id]);
$departments = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($departments);
?>
