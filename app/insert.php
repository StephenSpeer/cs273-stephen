<?php
require __DIR__ . '/db.php'; $errors = [];
if (isset($_POST['submit_form'])) {
    $f1 = trim($_POST['brand'] ?? '');
    $f2 = trim($_POST['version'] ?? '');
    if ($f1 === '') $errors[] = 'Brand is required.';
    elseif (!in_array($f1, ['Windows', 'Linux'], true)) $errors[] = 'Brand must be Windows or Linux.';
    if ($f2 === '') $errors[] = 'Version is required.';
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare('INSERT INTO OperatingSystem (Brand,Version) VALUES (:c1,:c2)');
            $stmt->execute([':c1'=>$f1, ':c2'=>$f2]);
            header('Location: insert.php?added=1'); exit;
        } catch (PDOException $e) { error_log($e->getMessage()); $errors[]='Database error.'; }
    }
}
?><!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'>
<title>Add Operating System</title>
<style>body{font-family:Arial;margin:2rem} .err{color:#c0392b} .errors{background:#fdf2f2;padding:.5rem 1rem} .ok{color:#1e7e34} .success{background:#eaf7ee;padding:.5rem 1rem}</style>
</head><body>
<h1>Add New Operating System</h1>
<a href='read.php'>Back to list</a>
<?php if (isset($_GET['added']) && $_GET['added'] === '1' && empty($errors)): ?>
<div class='success'><ul><li class='ok'>Operating system added.</li></ul></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
<div class='errors'><ul><?php foreach ($errors as $e): ?>
<li class='err'><?= htmlspecialchars($e) ?></li>
<?php endforeach; ?></ul></div>
<?php endif; ?>
<form method='post' action=''>
    <label>Brand (required): <select name='brand' required>
        <option value=''>-- Choose --</option>
        <?php foreach (['Windows', 'Linux'] as $b): ?>
        <option value='<?= $b ?>'<?= ($_POST['brand'] ?? '') === $b ? ' selected' : '' ?>><?= $b ?></option>
        <?php endforeach; ?>
    </select></label><br>
    <label>Version (required): <input name='version' required
        value='<?= htmlspecialchars($_POST["version"] ?? "") ?>'></label><br>
    <button name='submit_form'>Add Operating System</button>
</form></body></html>
