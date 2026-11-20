<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Complaint Status</title>
    <link rel="stylesheet" href="CSS.css">
    <style>
table, td, th {  
  border: 5px solid #173b6c;
  text-align: left;
}

table {
  border-collapse: collapse;
  width: 100%;
}

th,tr {
  padding: 10px;
}
tr:hover {background-color: #ccdcf2}
transition: 0.2s;
</style>
</head>

<body>

    <header>

        <img src="assets/uni-care-logo.jpeg" alt="Uni Care" style="width:180px;height:auto;display:block;margin:0 auto 12px;">
<h1>Complaint Status</h1>

        <nav>
            <a href="student_home.php">Home</a> 
            <a href="student_complaint.php">Submit Complaint</a> 
            <a href="student_status.php">Complaint Status</a> 
            <a href="student_contact.php">Contact</a>
        </nav>

     

    </header>

    <main>

        <h2>Recent Complaints</h2><form method="get">

</form>

        <table border="1">

            <caption>Complaint Status</caption>

            <thead>
                <tr>
                    <th>Complaint ID</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
<?php
require __DIR__ . '/config.php';
$code = trim($_GET['id'] ?? '');
if ($code !== '') {
    $q = $pdo->prepare('SELECT * FROM complaints WHERE submitter_type=? AND complaint_code=? ORDER BY created_at DESC');
    $q->execute(['Student', $code]);
} else {
    $q = $pdo->prepare('SELECT * FROM complaints WHERE submitter_type=? ORDER BY created_at DESC LIMIT 50');
    $q->execute(['Student']);
}
$rows = $q->fetchAll();
foreach ($rows as $r):
?>
<tr><td><?= htmlspecialchars($r['complaint_code']) ?></td>
<td><?= htmlspecialchars($r['category']) ?></td>
<td><?= htmlspecialchars(date('d-m-Y', strtotime($r['created_at']))) ?></td>
<td><?= htmlspecialchars($r['status']) ?></td></tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="4">No complaints submitted yet.</td></tr><?php endif; ?>
</tbody>
        </table>

        <br>

    </main>




</body>
</html>