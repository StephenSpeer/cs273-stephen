<?php
// Get the $pdo variable
require __DIR__ . '/db.php';
// Now use $pdo for queries
$stmt = $pdo->prepare(
  SELECT c.Category, COUNT(i.IssueID) AS ProblemCount
  FROM Categories c
  INNER JOIN Issues i ON i.CategoryID = c.CategoryID
  GROUP BY c.Category
  HAVING c.Category = 'Firewall'
  OR c.Category = 'Policies'
);

try {
$stmt = $pdo->prepare($sql);
$stmt->execute();
$rentals = $stmt->fetchAll();
} catch (PDOException $e) {
error_log($e->getMessage());
$rentals = [];
$error = 'Could not load rentals. Please try again.';
}

<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1'>
  <title>Active Rentals | Bike Shop</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 2rem; color: #333; }
    h1 { color: #2c7873; }
    table { border-collapse: collapse; width: 100%; margin-top: 1rem; }
    th { background: #065a82; color: white; padding: .5rem 1rem; text-align: left; }
    td { padding: .5rem 1rem; border-bottom: 1px solid #ddd; }
    tr:nth-child(even) { background: #f5f5f5; }
    .no-results { color: #888; font-style: italic; margin-top: 1rem; }
    .error { color: #c0392b; background: #fdf2f2; padding: .75rem; }
  </style>
</head>
<body>
      
<h1>Rental History</h1>
  <p>Showing all rentals with customer and bike details.</p>
<?php if (isset($error)): ?>
  <p class='error'><?= htmlspecialchars($error) ?></p>
<?php elseif (empty($rentals)): ?>
  <p class='no-results'>No rentals found.</p>
<?php else: ?>
  <p><?= count($rentals) ?> rental(s) found.</p>
  <!-- table continues on next slide -->
<?php endif; ?>

<table>
  <thead>
    <tr>
      <th>Customer</th>
      <th>Bike</th>
      <th>Start Date</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rentals as $row): ?>
    <tr>
      <td><?= htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) ?></td>
      <td><?= htmlspecialchars($row['Brand'] . ' ' . $row['Model']) ?></td>
      <td><?= htmlspecialchars($row['StartDate']) ?></td>
      <td><?= htmlspecialchars($row['Status']) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php endif; ?>
  
</body>
</html>
?>
