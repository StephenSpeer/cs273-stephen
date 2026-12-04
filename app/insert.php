
<?php
require __DIR__ . '/db.php';

$errors = [];

if (isset($_POST['submit_form'])) {

    $firstname = trim($_POST['firstname'] ?? '');
    $email = trim($_POST['email'] ?? '') ?: null;

    // Validate
    if ($firstname === '') {
        $errors[] = 'First name required.';
    }

    if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email.';
    }

    // Insert if valid
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Customers (FirstName, Email, IsActive)
                VALUES (:fn, :email, 1)'
            );

            $stmt->execute([
                ':fn'    => $firstname,
                ':email' => $email
            ]);

            header('Location: read.php?added=1');  // PRG
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Database error. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Record</title>
</head>
<body>

<h1>Add New Customer</h1>

<?php if (!empty($errors)): ?>
    <ul class="errors">
        <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="">
    <input
        name="firstname"
        value="<?= htmlspecialchars($_POST['firstname'] ?? '') ?>"
        required
    >

    <input
        type="email"
        name="email"
        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
    >

    <button name="submit_form">Add Customer</button>
</form>

</body>
</html>
