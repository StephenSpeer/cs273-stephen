<?php
// Get the $pdo variable
require __DIR__ . '/db.php';

// JOIN across Categories and Issues: count issues in the Firewall and Policies categories
$sql = "SELECT c.Category, COUNT(i.IssueID) AS IssueCount
        FROM Categories c
        INNER JOIN Issues i ON i.CategoryID = c.CategoryID
        WHERE c.Category IN ('Firewall', 'Policies')
        GROUP BY c.Category";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    $categories = [];
    $error = 'Could not load data. Please try again.';
}
?>
<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1'>
  <title>Policy &amp; Firewall Issue Count | CyberPatriot</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 2rem; color: #333; }
    h1 { color: #2c7873; }
    table { border-collapse: collapse; width: 100%; margin-top: 1rem; }
    th { background: #065a82; color: white; padding: .5rem 1rem; text-align: left; }
    td { padding: .5rem 1rem; border-bottom: 1px solid #ddd; }
    tr:nth-child(even) { background: #f5f5f5; }
    .no-results { color: #888; font-style: italic; margin-top: 1rem; }
    .error { color: #c0392b; background: #fdf2f2; padding: .75rem; }
    .success { color: #1e7e34; background: #eaf7ee; padding: .75rem; }
  </style>
</head>
<body>

<h1>Policy &amp; Firewall Issue Count</h1>

<?php if (isset($_GET['added']) && $_GET['added'] === '1'): ?>
  <p class='success'>Record added.</p>
<?php endif; ?>

<p>Showing number of issues in each of these two categories.</p>
<p><a href='insert.php'>+ Add a new issue</a></p>

<?php if (isset($error)): ?>
  <p class='error'><?= htmlspecialchars($error) ?></p>
<?php elseif (empty($categories)): ?>
  <p class='no-results'>No records found.</p>
<?php else: ?>
  <p><?= count($categories) ?> records found.</p>
  <table>
    <thead>
      <tr>
        <th>Category</th>
        <th>Issue Count</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row['Category']) ?></td>
        <td><?= htmlspecialchars($row['IssueCount']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

</body>
</html>
