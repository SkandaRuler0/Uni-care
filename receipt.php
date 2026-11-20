<?php
require __DIR__ . '/config.php';
$code = trim($_GET['id'] ?? '');
$q = $pdo->prepare('SELECT * FROM complaints WHERE complaint_code=?');
$q->execute([$code]); $c = $q->fetch();
if (!$c) { http_response_code(404); exit('Receipt not found.'); }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$home = $c['submitter_type'] === 'Teacher' ? 'teacher_home.php' : 'student_home.php';
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Uni Care Complaint Receipt</title><link rel="stylesheet" href="CSS.css"></head><body>
<header><img src="assets/uni-care-logo.jpeg" alt="Uni Care" style="width: 200px;height:auto;display:block;margin:0 auto 12px;">
<h1>Uni Care - Complaint Receipt</h1><nav><a href="<?= e($home) ?>">Home</a></nav></header>
<main><h2>Complaint submitted successfully</h2>
<p>Your complaint has been saved. Keep this receipt ID to check its progress.</p>
<h2><?= e($c['complaint_code']) ?></h2>
<table border="1">
<?php foreach (['submitter_type'=>'Portal','person_name'=>'Name','person_id'=>'Student / Faculty ID','email'=>'Email','category'=>'Category','priority'=>'Priority','description'=>'Description','status'=>'Status','created_at'=>'Submitted on'] as $k=>$label): ?>
<tr><th><?= e($label) ?></th><td><?= nl2br(e($c[$k] ?? '')) ?></td></tr>
<?php endforeach; ?>
</table>
<p><button onclick="window.print()">Print / Save receipt</button></p>
<p><a href="<?= e($home) ?>">Return to portal</a></p></main></body></html>
