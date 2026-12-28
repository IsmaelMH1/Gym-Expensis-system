<?php
require "db.php";
require "auth.php";
require "helpers.php";
require_login();

/* ========= ADD, EDIT, DELETE ========= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $field = fn($name) => is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : "";
  $action = $field("action");
  $id = (int)$field("id");

  if (!csrf_ok()) {
    flash("Your session ended before this was saved. Please try again.", "bad");
  } elseif ($action === "delete") {
    $stmt = $pdo->prepare("DELETE FROM expenses WHERE id = ?");
    $stmt->execute([$id]);
    flash("Expense deleted");
  } else {
    $date = DateTime::createFromFormat("!Y-m-d", $field("expense_date"));
    $validDate = $date && $date->format("Y-m-d") === $field("expense_date");
    $amount = $field("amount");
    $validAmount = is_numeric($amount) && round((float)$amount, 2) > 0 && (float)$amount < 100000000;
    $category = $field("category");
    $note = $field("note");

    if (!$validDate || !$validAmount || $category === "" || mb_strlen($category) > 100 || mb_strlen($note) > 255) {
      flash("Not saved. Enter a category, an amount above 0 and a real date.", "bad");
    } else {
      $values = [$date->format("Y-m-d"), round((float)$amount, 2), $category, $note === "" ? null : $note];
      if ($action === "update" && $id > 0) {
        $stmt = $pdo->prepare("UPDATE expenses SET expense_date=?, amount=?, category=?, note=? WHERE id=?");
        $stmt->execute([...$values, $id]);
        flash("Changes saved");
      } else {
        $stmt = $pdo->prepare("INSERT INTO expenses (expense_date, amount, category, note) VALUES (?, ?, ?, ?)");
        $stmt->execute($values);
        flash("Expense added");
      }
      $_GET = ["month" => $date->format("Y-m")]; // show the month that has this expense
    }
  }
  header("Location: expenses.php?month=" . chosen_month());
  exit;
}

/* ========= FILTERS ========= */
$month = chosen_month();
[$start, $end] = month_range($month);
$text = fn($name) => is_string($_GET[$name] ?? null) ? trim($_GET[$name]) : "";
$search = $text("q");
$category = $text("category");

$where = "expense_date BETWEEN ? AND ?";
$values = [$start, $end];
if ($category !== "") {
  $where .= " AND category = ?";
  $values[] = $category;
}
if ($search !== "") {
  $where .= " AND (category LIKE ? OR note LIKE ?)";
  $like = "%" . addcslashes($search, "%_\\") . "%";
  array_push($values, $like, $like);
}
$stmt = $pdo->prepare("SELECT id, expense_date, category, amount, note FROM expenses WHERE $where ORDER BY expense_date DESC, id DESC");
$stmt->execute($values);
$rows = $stmt->fetchAll();

if (($_GET["export"] ?? "") === "csv") {
  send_csv("expenses-$month.csv", ["Date", "Category", "Amount", "Note"],
    array_map(fn($r) => [$r["expense_date"], $r["category"], (float)$r["amount"], $r["note"] ?? ""], $rows));
}

// Group by day, like a bank statement.
$days = [];
foreach ($rows as $r) $days[$r["expense_date"]][] = $r;

$monthCategories = array_map("strval", array_keys(categories_between($pdo, $start, $end)));
sort($monthCategories, SORT_NATURAL | SORT_FLAG_CASE);
if ($category !== "" && !in_array($category, $monthCategories)) $monthCategories[] = $category;
$filters = array_filter(["category" => $category, "q" => $search], fn($v) => $v !== "");

$pageTitle  = "Expenses";
$pageNote   = month_name($month);
$activeMenu = "expenses";
ob_start(); ?>
<?= month_stepper($month, $filters) ?>
<a class="button" href="?<?= e(http_build_query(["month" => $month, "export" => "csv"] + $filters)) ?>"><?= icon("download") ?>Export</a>
<?php
$pageActions = ob_get_clean();
ob_start();
?>
<section class="panel ledger">
  <form class="filters" method="get">
    <input type="hidden" name="month" value="<?= e($month) ?>">
    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search category or note" aria-label="Search category or note">
    <select name="category" aria-label="Category" data-submit>
      <option value="">All categories</option>
      <?php foreach ($monthCategories as $name): ?>
        <option <?= $name === $category ? "selected" : "" ?>><?= e($name) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="button" type="submit">Search</button>
    <?php if ($filters): ?><a class="more" href="?month=<?= e($month) ?>">Clear</a><?php endif; ?>
    <p class="found"><?= count($rows) ?> <?= count($rows) === 1 ? "expense" : "expenses" ?><strong><?= money(array_sum(array_column($rows, "amount"))) ?></strong></p>
  </form>

  <?php if (!$rows): ?>
    <p class="none"><?= $filters ? "Nothing matches in " . e(month_name($month)) . "." : "No expenses in " . e(month_name($month)) . ". Use “Add expense” to record one." ?></p>
  <?php endif; ?>

  <?php foreach ($days as $day => $list): ?>
    <section class="day">
      <h2>
        <time datetime="<?= e($day) ?>"><?= $day === date("Y-m-d") ? "Today" : date("l", strtotime($day)) ?> <span><?= date("j F", strtotime($day)) ?></span></time>
        <span class="amount"><?= money(array_sum(array_column($list, "amount"))) ?></span>
      </h2>
      <ul class="entries">
        <?php foreach ($list as $r): ?>
          <li>
            <strong><?= e($r["category"]) ?></strong>
            <span class="note"><?= e($r["note"]) ?></span>
            <span class="amount"><?= money($r["amount"]) ?></span>
            <span class="tools">
              <button type="button" class="icon-button" title="Edit" aria-label="Edit <?= e($r["category"]) ?>, <?= money($r["amount"]) ?>"
                data-edit="<?= e(json_encode($r)) ?>"><?= icon("edit") ?></button>
              <button type="button" class="icon-button remove" title="Delete" aria-label="Delete <?= e($r["category"]) ?>, <?= money($r["amount"]) ?>"
                data-delete="<?= (int)$r["id"] ?>" data-text="<?= e($r["category"]) ?>, <?= money($r["amount"]) ?> on <?= date("j F Y", strtotime($day)) ?>"><?= icon("delete") ?></button>
            </span>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endforeach; ?>
</section>

<dialog id="deleteDialog" aria-labelledby="deleteTitle">
  <form method="post" action="expenses.php?month=<?= e($month) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id">
    <h2 id="deleteTitle">Delete this expense?</h2>
    <p><span data-text></span>. This cannot be undone.</p>
    <div class="dialog-actions">
      <button type="button" class="button" data-close>Cancel</button>
      <button type="submit" class="button danger">Delete expense</button>
    </div>
  </form>
</dialog>
<?php
$content = ob_get_clean();
include "layout.php";
