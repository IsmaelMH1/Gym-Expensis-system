<?php
// The frame around every page. A page sets $pageTitle, $pageNote, $activeMenu, $content
// and, when it needs them, $pageActions and $scripts.
$message = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
$menu = [
  "Daily work" => [
    "overview" => ["index.php", "overview", "Overview"],
    "expenses" => ["expenses.php", "list", "Expenses"],
  ],
  "Planning" => [
    "budgets"  => ["budgets.php", "budget", "Budgets"],
    "monthly"  => ["monthly.php", "report", "Monthly report"],
  ],
];
$thisMonth = date("Y-m");
[$monthStart, $monthEnd] = month_range($thisMonth);
$monthCount = (int)$pdo->query("SELECT COUNT(*) FROM expenses WHERE expense_date BETWEEN '$monthStart' AND '$monthEnd'")->fetchColumn();
$allBudgets = budgets($pdo);
$budgetTotal = array_sum($allBudgets);
$budgetSpent = total_between($pdo, $monthStart, $monthEnd);
$budgetUsed = $budgetTotal ? $budgetSpent / $budgetTotal * 100 : 0;
$knownCategories = $pdo->query("SELECT category FROM expenses UNION SELECT category FROM budgets ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$knownPayees = $pdo->query("SELECT DISTINCT paid_to FROM expenses WHERE paid_to IS NOT NULL ORDER BY paid_to")->fetchAll(PDO::FETCH_COLUMN);
$everywhere = ($_GET["all"] ?? "") === "1" && is_string($_GET["q"] ?? null) ? trim($_GET["q"]) : "";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?>, Fitness Gym Expenses System</title>
  <link rel="icon" href="assets/logo.svg">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="layout">
  <aside>
    <a class="brand" href="index.php"><img src="assets/logo.svg" alt="" width="38" height="38"><span><strong>Fitness Gym</strong>Expenses System</span></a>
    <nav aria-label="Main">
      <?php foreach ($menu as $group => $links): ?>
        <p><?= $group ?></p>
        <?php foreach ($links as $key => [$file, $iconName, $label]): ?>
          <a href="<?= $file ?>" <?= $activeMenu === $key ? 'aria-current="page"' : "" ?>><?= icon($iconName) ?><?= $label ?><?php if ($key === "expenses" && $monthCount): ?><b title="This month"><?= $monthCount ?></b><?php endif; ?></a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>

    <a class="month-card" href="budgets.php">
      <span><?= date("F") ?> budget<?php if ($budgetTotal): ?><strong><?= round($budgetUsed) ?>%</strong><?php endif; ?></span>
      <?php if ($budgetTotal): ?>
        <i class="bar <?= budget_state($budgetSpent, $budgetTotal) ?>" aria-hidden="true"><b style="width:<?= min(100, round($budgetUsed, 1)) ?>%"></b></i>
        <small><?= money($budgetSpent) ?> of <?= money($budgetTotal) ?></small>
        <small><?= plural(date("t") - date("j"), "day", "days") ?> left in the month</small>
      <?php else: ?>
        <small>Set a budget to follow it here.</small>
      <?php endif; ?>
    </a>

    <form class="account" method="post" action="logout.php">
      <?= csrf_field() ?>
      <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($_SESSION["username"], 0, 1))) ?></span>
      <span><strong><?= e($_SESSION["username"]) ?></strong>Gym account</span>
      <button type="submit" class="icon-button" title="Log out" aria-label="Log out"><?= icon("out") ?></button>
    </form>
  </aside>

  <div class="work">
    <div class="topbar">
      <form class="find" action="expenses.php" role="search">
        <?= icon("search") ?>
        <input type="hidden" name="all" value="1">
        <input type="search" name="q" value="<?= e($everywhere) ?>" placeholder="Search all months by category, supplier or note" aria-label="Search all expenses" required>
      </form>
      <span class="today"><?= icon("calendar") ?><?= date("D j M Y") ?></span>
      <button type="button" class="button primary" data-add><?= icon("plus") ?>Add expense</button>
    </div>
    <main>
      <header class="page-head">
        <div><h1><?= e($pageTitle) ?></h1><p><?= e($pageNote) ?></p></div>
        <div class="page-actions"><?= $pageActions ?? "" ?></div>
      </header>
      <?php if ($message): ?><p class="message <?= e($message["type"]) ?>" role="status"><?= icon($message["type"] === "bad" ? "alert" : "check") ?><?= e($message["text"]) ?></p><?php endif; ?>
      <?= $content ?>
    </main>
  </div>
</div>

<dialog id="expenseDialog" aria-labelledby="expenseTitle">
  <form method="post" action="expenses.php" autocomplete="off">
    <?= csrf_field() ?>
    <input type="hidden" name="action">
    <input type="hidden" name="id">
    <header class="dialog-head"><span class="panel-icon"><?= icon("list") ?></span><div><h2 id="expenseTitle">Add expense</h2><p>It counts in the month of its date.</p></div></header>
    <label class="amount-field">Amount
      <span><?= e($config["CURRENCY"]) ?><input name="amount" type="number" inputmode="decimal" step="0.01" min="0.01" max="99999999.99" placeholder="0.00" required></span>
    </label>
    <div class="pair">
      <label>Category<input name="category" list="categories" maxlength="100" placeholder="Rent" required></label>
      <label>Date<input name="expense_date" type="date" data-today="<?= date("Y-m-d") ?>" required></label>
    </div>
    <label>Paid to, optional<input name="paid_to" list="payees" maxlength="100" placeholder="Supplier or person"></label>
    <fieldset class="methods">
      <legend>Payment method</legend>
      <?php foreach (METHODS as $name): ?>
        <label><input type="radio" name="method" value="<?= $name ?>" required><span><?= icon(["Cash" => "cash", "Card" => "card", "Bank transfer" => "bank"][$name]) ?><?= $name ?></span></label>
      <?php endforeach; ?>
    </fieldset>
    <label>Note, optional<input name="note" maxlength="255" placeholder="What was it for?"></label>
    <datalist id="categories"><?php foreach ($knownCategories as $name): ?><option value="<?= e($name) ?>"><?php endforeach; ?></datalist>
    <datalist id="payees"><?php foreach ($knownPayees as $name): ?><option value="<?= e($name) ?>"><?php endforeach; ?></datalist>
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
