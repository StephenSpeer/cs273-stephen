<?php
// Get the $pdo variable
require __DIR__ . '/db.php';

$errors = [];

// Load dropdown options from the lookup tables (also used as validation whitelists)
try {
    $osList = $pdo->query(
        'SELECT OperatingSystemID, Brand, Version FROM OperatingSystem ORDER BY Brand, Version'
    )->fetchAll();
    $categoryList = $pdo->query(
        'SELECT CategoryID, Category FROM Categories ORDER BY Category'
    )->fetchAll();
    $resourceList = $pdo->query(
        'SELECT ResourceID, ResourceName FROM Resources ORDER BY ResourceName'
    )->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    $osList = $categoryList = $resourceList = [];
    $errors[] = 'Could not load form options. Please try again.';
}

$validOsIds       = array_column($osList, 'OperatingSystemID');
$validCategoryIds = array_column($categoryList, 'CategoryID');
$validResourceIds = array_column($resourceList, 'ResourceID');

if (isset($_POST['submit_form'])) {

    // Trim every input
    $osId        = trim($_POST['operating_system_id'] ?? '');
    $categoryId  = trim($_POST['category_id'] ?? '');
    $priority    = trim($_POST['priority'] ?? '');
    $difficulty  = trim($_POST['difficulty'] ?? '');
    $resourceId  = trim($_POST['resource_id'] ?? '');
    $guiFix      = trim($_POST['gui_fix'] ?? '');
    $cliFix      = trim($_POST['cli_fix'] ?? '');
    $sideEffects = trim($_POST['side_effects'] ?? '');

    // Required fields
    if ($osId === '')       { $errors[] = 'Operating system is required.'; }
    if ($categoryId === '') { $errors[] = 'Category is required.'; }
    if ($priority === '')   { $errors[] = 'Priority is required.'; }
    if ($difficulty === '') { $errors[] = 'Difficulty is required.'; }
    if ($guiFix === '')     { $errors[] = 'GUI fix is required.'; }
    if ($cliFix === '')     { $errors[] = 'CLI fix is required.'; }

    // Format rule: whitelist -- dropdown values must be real IDs from the lookup tables
    if ($osId !== '' && !in_array((int)$osId, $validOsIds, true)) {
        $errors[] = 'Please choose a valid operating system.';
    }
    if ($categoryId !== '' && !in_array((int)$categoryId, $validCategoryIds, true)) {
        $errors[] = 'Please choose a valid category.';
    }
    if ($resourceId !== '' && !in_array((int)$resourceId, $validResourceIds, true)) {
        $errors[] = 'Please choose a valid resource.';
    }

    // Format rule: number range -- Priority and Difficulty must be whole numbers from 1 to 3
    $range = ['options' => ['min_range' => 1, 'max_range' => 3]];
    if ($priority !== '' && filter_var($priority, FILTER_VALIDATE_INT, $range) === false) {
        $errors[] = 'Priority must be a whole number from 1 to 3.';
    }
    if ($difficulty !== '' && filter_var($difficulty, FILTER_VALIDATE_INT, $range) === false) {
        $errors[] = 'Difficulty must be a whole number from 1 to 3.';
    }

    // Insert if valid
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Issues
                    (OperatingSystemID, CategoryID, Priority, Difficulty, ResourceID, GUIFix, CLIFix, SideEffects)
                 VALUES
                    (:os_id, :category_id, :priority, :difficulty, :resource_id, :gui_fix, :cli_fix, :side_effects)'
            );

            $stmt->execute([
                ':os_id'        => (int)$osId,
                ':category_id'  => (int)$categoryId,
                ':priority'     => (int)$priority,
                ':difficulty'   => (int)$difficulty,
                ':resource_id'  => $resourceId === '' ? null : (int)$resourceId,
                ':gui_fix'      => $guiFix,
                ':cli_fix'      => $cliFix,
                ':side_effects' => $sideEffects === '' ? null : $sideEffects,
            ]);

            header('Location: read.php?added=1');  // Post-Redirect-Get
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Database error. Please try again.';
        }
    }
}

// Helper: keep the user's choice selected after a failed submit
function selected($field, $value) {
    return (isset($_POST[$field]) && (string)$_POST[$field] === (string)$value) ? ' selected' : '';
}
?>
<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1'>
  <title>Add Issue | CyberPatriot</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 2rem; color: #333; max-width: 720px; }
    h1 { color: #2c7873; }
    label { display: block; font-weight: bold; margin-top: 1rem; }
    select, input, textarea { width: 100%; padding: .5rem; margin-top: .25rem; box-sizing: border-box; font: inherit; }
    textarea { min-height: 5rem; }
    .hint { font-weight: normal; color: #888; }
    button { margin-top: 1.5rem; background: #065a82; color: white; border: 0; padding: .6rem 1.4rem; cursor: pointer; }
    .errors { color: #c0392b; background: #fdf2f2; padding: .75rem 2rem; }
  </style>
</head>
<body>

<p><a href='read.php'>&larr; Back to issue counts</a></p>

<h1>Add New Issue</h1>

<?php if (!empty($errors)): ?>
  <ul class='errors'>
    <?php foreach ($errors as $err): ?>
      <li><?= htmlspecialchars($err) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method='post' action=''>

  <label for='operating_system_id'>Operating System</label>
  <select id='operating_system_id' name='operating_system_id' required>
    <option value=''>-- Choose an operating system --</option>
    <?php foreach ($osList as $os): ?>
      <option value='<?= htmlspecialchars($os['OperatingSystemID']) ?>'<?= selected('operating_system_id', $os['OperatingSystemID']) ?>>
        <?= htmlspecialchars($os['Brand'] . ' ' . $os['Version']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for='category_id'>Category</label>
  <select id='category_id' name='category_id' required>
    <option value=''>-- Choose a category --</option>
    <?php foreach ($categoryList as $cat): ?>
      <option value='<?= htmlspecialchars($cat['CategoryID']) ?>'<?= selected('category_id', $cat['CategoryID']) ?>>
        <?= htmlspecialchars($cat['Category']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for='priority'>Priority <span class='hint'>(1 = low, 3 = high)</span></label>
  <input type='number' id='priority' name='priority' min='1' max='3' step='1' required
         value='<?= htmlspecialchars($_POST['priority'] ?? '') ?>'>

  <label for='difficulty'>Difficulty <span class='hint'>(1 = easy, 3 = hard)</span></label>
  <input type='number' id='difficulty' name='difficulty' min='1' max='3' step='1' required
         value='<?= htmlspecialchars($_POST['difficulty'] ?? '') ?>'>

  <label for='resource_id'>Resource <span class='hint'>(optional)</span></label>
  <select id='resource_id' name='resource_id'>
    <option value=''>-- None --</option>
    <?php foreach ($resourceList as $res): ?>
      <option value='<?= htmlspecialchars($res['ResourceID']) ?>'<?= selected('resource_id', $res['ResourceID']) ?>>
        <?= htmlspecialchars($res['ResourceName']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for='gui_fix'>GUI Fix</label>
  <textarea id='gui_fix' name='gui_fix' required><?= htmlspecialchars($_POST['gui_fix'] ?? '') ?></textarea>

  <label for='cli_fix'>CLI Fix</label>
  <textarea id='cli_fix' name='cli_fix' required><?= htmlspecialchars($_POST['cli_fix'] ?? '') ?></textarea>

  <label for='side_effects'>Side Effects <span class='hint'>(optional)</span></label>
  <textarea id='side_effects' name='side_effects'><?= htmlspecialchars($_POST['side_effects'] ?? '') ?></textarea>

  <button type='submit' name='submit_form'>Add Issue</button>
</form>

</body>
</html>
