<?php
require __DIR__ . '/db.php'; $errors = [];
if (isset($_POST['submit_form'])) {
    $f1 = trim($_POST['field1'] ?? '');
    $f2 = trim($_POST['field2'] ?? '') ?: null;
    if ($f1 === '') $errors[] = 'Field1 is required.';
    if ($f2 && !filter_var($f2, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare('INSERT INTO YourTable (col1,col2) VALUES (:c1,:c2)');
            $stmt->execute([':c1'=>$f1, ':c2'=>$f2]);
            header('Location: read.php?added=1'); exit;
        } catch (PDOException $e) { error_log($e->getMessage()); $errors[]='Database error.'; }
    }
}
?><!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'>
<title>Add Record</title>
<style>body{font-family:Arial;margin:2rem} .err{color:#c0392b} .errors{background:#fdf2f2;padding:.5rem 1rem}</style>
</head><body>
<h1>Add New Record</h1>
<a href='read.php'>Back to list</a>
<?php if (!empty($errors)): ?>
<div class='errors'><ul><?php foreach ($errors as $e): ?>
<li class='err'><?= htmlspecialchars($e) ?></li>
<?php endforeach; ?></ul></div>
<?php endif; ?>
<form method='post' action=''>
    <label>Field1 (required): <input name='field1' required
        value='<?= htmlspecialchars($_POST["field1"] ?? "") ?>'></label><br>
    <label>Field2 (email): <input type='email' name='field2'
        value='<?= htmlspecialchars($_POST["field2"] ?? "") ?>'></label><br>
    <button name='submit_form'>Add Record</button>
</form></body></html>
