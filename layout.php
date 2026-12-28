<?php
// The frame around every page. A page sets $pageTitle, $pageNote, $activeMenu, $content
// and, when it needs them, $pageActions and $scripts.
$message = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
$knownCategories = $pdo->query("SELECT DISTINCT category FROM expenses ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$menu = [
  "overview" => ["index.php", "overview", "Overview"],
  "expenses" => ["expenses.php", "list", "Expenses"],
  "monthly"  => ["monthly.php", "report", "Monthly report"],
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?>, Fitness One Gym</title>
  <link rel="icon" href="assets/logo.svg">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="layout">
  <aside>
    <a class="brand" href="index.php"><img src="assets/logo.svg" alt="" width="38" height="38"><span><strong>Fitness One Gym</strong>Expenses</span></a>
    <nav aria-label="Main">
      <?php foreach ($menu as $key => [$file, $iconName, $label]): ?>
        <a href="<?= $file ?>" <?= $activeMenu === $key ? 'aria-current="page"' : "" ?>><?= icon($iconName) ?><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
    <form class="account" method="post" action="logout.php">
      <?= csrf_field() ?>
      <span><?= e($_SESSION["username"]) ?></span>
      <button type="submit" class="icon-button" title="Log out" aria-label="Log out"><?= icon("out") ?></button>
    </form>
  </aside>

  <main>
    <header class="page-head">
      <div><h1><?= e($pageTitle) ?></h1><p><?= e($pageNote) ?></p></div>
      <div class="page-actions">
        <?= $pageActions ?? "" ?>
        <button type="button" class="button primary" data-add><?= icon("plus") ?>Add expense</button>
      </div>
    </header>
    <?php if ($message): ?><p class="message <?= e($message["type"]) ?>" role="status"><?= e($message["text"]) ?></p><?php endif; ?>
    <?= $content ?>
  </main>
</div>

<dialog id="expenseDialog" aria-labelledby="expenseTitle">
  <form method="post" action="expenses.php" autocomplete="off">
    <?= csrf_field() ?>
    <input type="hidden" name="action">
    <input type="hidden" name="id">
    <h2 id="expenseTitle">Add expense</h2>
    <label class="amount-field">Amount
      <span><?= e($config["CURRENCY"]) ?><input name="amount" type="number" inputmode="decimal" step="0.01" min="0.01" max="99999999.99" placeholder="0.00" required></span>
    </label>
    <div class="pair">
      <label>Category<input name="category" list="categories" maxlength="100" placeholder="Rent" required></label>
      <label>Date<input name="expense_date" type="date" data-today="<?= date("Y-m-d") ?>" required></label>
    </div>
    <label>Note, optional<input name="note" maxlength="255"></label>
    <datalist id="categories"><?php foreach ($knownCategories as $name): ?><option value="<?= e($name) ?>"><?php endforeach; ?></datalist>
    <div class="dialog-actions">
      <button type="button" class="button" data-close>Cancel</button>
      <button type="submit" class="button primary" data-save>Add expense</button>
    </div>
  </form>
</dialog>

<?php foreach ($scripts ?? [] as $file): ?><script src="<?= e($file) ?>"></script><?php endforeach; ?>
<script src="assets/app.js"></script>
</body>
</html>
