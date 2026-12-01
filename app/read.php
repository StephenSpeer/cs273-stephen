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
$stmt->execute(['Active']);
$rows = $stmt->fetchAll();
?>
