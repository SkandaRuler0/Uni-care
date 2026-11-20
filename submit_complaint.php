<?php
require __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$type = ($_POST['submitter_type'] ?? '') === 'Teacher' ? 'Teacher' : 'Student';
$name = trim($_POST[$type === 'Teacher' ? 'teachername' : 'name'] ?? '');
$personId = trim($_POST[$type === 'Teacher' ? 'facultyid' : 'studentid'] ?? '');
$email = trim($_POST['email'] ?? '');
$department = trim($_POST['department'] ?? '');
$category = trim($_POST['category'] ?? '');
$priority = strtolower(trim($_POST['priority'] ?? ''));
$location = trim($_POST['location'] ?? '');
$description = trim($_POST['description'] ?? '');
$confirmed = isset($_POST['confirm']);

if ($name === '' || $personId === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $category === '' || !in_array($priority, ['low','medium','high'], true) ||
    $description === '' || !$confirmed) {
    http_response_code(400);
    exit('Please go back and complete all required fields correctly.');
}
$stmt = $pdo->prepare('INSERT INTO complaints
(submitter_type, person_name, person_id, email, department, category, priority, location, description)
VALUES (:type,:name,:pid,:email,:dept,:category,:priority,:location,:description)');
$stmt->execute([
 ':type'=>$type, ':name'=>$name, ':pid'=>$personId, ':email'=>$email,
 ':dept'=>$department ?: null, ':category'=>$category, ':priority'=>ucfirst($priority),
 ':location'=>$location ?: null, ':description'=>$description
]);
$id = (int)$pdo->lastInsertId();
$code = 'UC-' . date('Y') . '-' . str_pad((string)$id, 6, '0', STR_PAD_LEFT);
$pdo->prepare('UPDATE complaints SET complaint_code=? WHERE id=?')->execute([$code,$id]);
header('Location: receipt.php?id=' . urlencode($code));
exit;
