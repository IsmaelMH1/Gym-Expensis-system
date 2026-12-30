<?php
require "db.php";
require "auth.php";
require "helpers.php";
require_login();

/* ========= SET, REMOVE ========= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $field = fn($name) => is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : "";
  $category = $field("category");
  $amount = $field("amount");
  if (!csrf_ok()) {
    flash("Your session ended before this was saved. Please try again.", "bad");
  } elseif ($field("action") === "remove") {
    $pdo->prepare("DELETE FROM budgets WHERE category = ?")->execute([$category]);
    flash("Budget removed. The expenses stay.");
  } elseif ($category === "" || mb_strlen($category) > 100 || !is_numeric($amount) || round((float)$amount, 2) <= 0 || (float)$amount >= 100000000) {
    flash("Not saved. Enter a category and an amount above 0.", "bad");
  } else {
    $amount = round((float)$amount, 2);
    $pdo->prepare("INSERT INTO budgets (category, amount) VALUES (?, ?) ON DUPLICATE KEY UPDATE amount = ?")->execute([$category, $amount, $amount]);
    flash("Budget saved");
  }
  header("Location: budgets.php?month=" . chosen_month());
  exit;
}

$month = chosen_month();
[$start, $end] = month_range($month);
$budgets = budgets($pdo);
$spentBy = categories_between($pdo, $start, $end);

$list = [];
foreach ($budgets as $name => $amount) {
  $spent = $spentBy[$name]["total"] ?? 0;
  $list[] = ["name" => (string)$name, "budget" => $amount, "spent" => $spent, "entries" => $spentBy[$name]["entries"] ?? 0, "state" => budget_state($spent, $amount)];
}
$without = array_diff_key($spentBy, $budgets);
$total = array_sum($budgets);
$spent = array_sum(array_column($list, "spent"));
$count = fn($state) => count(array_filter($list, fn($b) => $b["state"] === $state));
$labels = ["ok" => "On budget", "near" => "Almost used", "over" => "Over budget"];

$pageTitle  = "Budgets";
$pageNote   = "The plan for each category in " . month_name($month);
$activeMenu = "budgets";
ob_start(); ?>
<?= month_stepper($month) ?>
<button type="button" class="button" data-budget='{"category":"","amount":0}'><?= icon("plus") ?>New budget</button>
<?php
$pageActions = ob_get_clean();
ob_start();
?>
<section class="metrics" aria-label="All budgets">
  <?= metric("budget", "Planned for a month", money($total), plural(count($list), "category", "categories") . " with a budget", "lead") ?>
  <?= metric("wallet", "Spent from it", money($spent), ($total ? round($spent / $total * 100) : 0) . "% of the plan") ?>
  <?= metric("alert", "Almost used", $count("near"), "85% or more is spent") ?>
  <?= metric("top", "Over budget", $count("over"), $count("over") ? "Look at these first" : "Nothing is over", $count("over") ? "warn" : "") ?>
</section>

<?php if (!$list): ?>
  <section class="panel"><p class="none">No budgets yet. Use “New budget” to plan the first category.</p></section>
<?php else: ?>
  <section class="budget-grid" aria-label="Budget of each category">
    <?php foreach ($list as $b): $left = $b["budget"] - $b["spent"]; ?>
      <article class="panel budget <?= $b["state"] ?>">
        <header><?= category_tile($b["name"]) ?><div><h2><?= e($b["name"]) ?></h2><p><?= plural($b["entries"], "expense", "expenses") ?></p></div><span class="state <?= $b["state"] ?>"><?= $labels[$b["state"]] ?></span></header>
        <p class="value"><?= money($b["spent"]) ?><span>of <?= money($b["budget"]) ?></span></p>
        <i class="bar <?= $b["state"] ?>" aria-hidden="true"><b style="width:<?= min(100, round($b["spent"] / $b["budget"] * 100, 1)) ?>%"></b></i>
        <footer>
          <span><strong><?= money(abs($left)) ?></strong> <?= $left < 0 ? "over" : "left" ?></span>
          <a class="button small" href="expenses.php?<?= e(http_build_query(["month" => $month, "category" => $b["name"]])) ?>">Expenses</a>
          <button type="button" class="button small" data-budget="<?= e(json_encode(["category" => $b["name"], "amount" => $b["budget"]])) ?>">Change</button>
        </footer>
      </article>
    <?php endforeach; ?>
  </section>
<?php endif; ?>

<?php if ($without): ?>
  <section class="panel">
    <?= panel_head("alert", "Spending without a budget", "These categories have expenses and no plan yet") ?>
    <ul class="no-budget">
      <?php foreach ($without as $name => $c): ?>
        <li><?= category_tile($name) ?><strong><?= e($name) ?></strong><span><?= money($c["total"]) ?></span><button type="button" class="button small" data-budget="<?= e(json_encode(["category" => (string)$name, "amount" => 0])) ?>">Set a budget</button></li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endif; ?>

<dialog id="budgetDialog" aria-labelledby="budgetTitle">
  <form method="post" action="budgets.php?month=<?= e($month) ?>" autocomplete="off">
    <?= csrf_field() ?>
    <header class="dialog-head"><span class="panel-icon"><?= icon("budget") ?></span><div><h2 id="budgetTitle">New budget</h2><p>The same plan is used for every month.</p></div></header>
    <label>Category<input name="category" list="categories" maxlength="100" required></label>
    <label class="amount-field">Amount for a month
      <span><?= e($config["CURRENCY"]) ?><input name="amount" type="number" inputmode="decimal" step="0.01" min="0.01" max="99999999.99" placeholder="0.00" required></span>
    </label>
    <div class="dialog-actions">
      <button type="submit" class="button danger-text" name="action" value="remove" formnovalidate data-remove>Remove</button>
      <button type="button" class="button" data-close>Cancel</button>
      <button type="submit" class="button primary">Save budget</button>
    </div>
  </form>
</dialog>
<?php
$content = ob_get_clean();
include "layout.php";
