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
    $paidTo = $field("paid_to");
    $method = in_array($field("method"), METHODS, true) ? $field("method") : null;

    if (!$validDate || !$validAmount || $category === "" || mb_strlen($category) > 100 || mb_strlen($note) > 255 || mb_strlen($paidTo) > 100) {
      flash("Not saved. Enter a category, an amount above 0 and a real date.", "bad");
    } else {
      $values = [$date->format("Y-m-d"), round((float)$amount, 2), $category, $paidTo === "" ? null : $paidTo, $method, $note === "" ? null : $note];
      if ($action === "update" && $id > 0) {
        $stmt = $pdo->prepare("UPDATE expenses SET expense_date=?, amount=?, category=?, paid_to=?, method=?, note=? WHERE id=?");
        $stmt->execute([...$values, $id]);
        flash("Changes saved");
      } else {
        $stmt = $pdo->prepare("INSERT INTO expenses (expense_date, amount, category, paid_to, method, note) VALUES (?, ?, ?, ?, ?, ?)");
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
$method = in_array($text("method"), METHODS, true) ? $text("method") : "";
$all = $text("all") === "1" && $search !== ""; // a search from the top bar looks in every month

$where = "1 = 1";
$values = [];
if (!$all) {
  $where = "expense_date BETWEEN ? AND ?";
  $values = [$start, $end];
}
foreach (["category" => $category, "method" => $method] as $column => $value) {
  if ($value === "") continue;
  $where .= " AND $column = ?";
  $values[] = $value;
}
if ($search !== "") {
  $where .= " AND (category LIKE ? OR note LIKE ? OR paid_to LIKE ?)";
  $like = "%" . addcslashes($search, "%_\\") . "%";
  array_push($values, $like, $like, $like);
}
$stmt = $pdo->prepare("SELECT id, expense_date, category, paid_to, method, amount, note FROM expenses WHERE $where ORDER BY expense_date DESC, id DESC");
$stmt->execute($values);
$rows = $stmt->fetchAll();

if (($_GET["export"] ?? "") === "csv") {
  send_csv($all ? "expenses-search.csv" : "expenses-$month.csv", ["Date", "Category", "Paid to", "Method", "Amount", "Note"],
    array_map(fn($r) => [$r["expense_date"], $r["category"], $r["paid_to"] ?? "", $r["method"] ?? "", (float)$r["amount"], $r["note"] ?? ""], $rows));
}

// Group by day, like a bank statement.
$days = [];
foreach ($rows as $r) $days[$r["expense_date"]][] = $r;

$total = array_sum(array_column($rows, "amount"));
$largest = $rows ? $rows[array_search(max(array_column($rows, "amount")), array_column($rows, "amount"))] : null;
$byMethod = [];
foreach ($rows as $r) $byMethod[$r["method"] ?? "Not recorded"] = ($byMethod[$r["method"] ?? "Not recorded"] ?? 0) + $r["amount"];
arsort($byMethod);

$monthCategories = array_map("strval", array_keys(categories_between($pdo, $start, $end)));
sort($monthCategories, SORT_NATURAL | SORT_FLAG_CASE);
if ($category !== "" && !in_array($category, $monthCategories)) $monthCategories[] = $category;
$filters = array_filter(["category" => $category, "method" => $method, "q" => $search], fn($v) => $v !== "");
$here = $all ? ["all" => 1] : ["month" => $month];

$pageTitle  = $all ? "Search results" : "Expenses";
$pageNote   = $all ? "“{$search}” in every month" : "Every expense in " . month_name($month) . ", day by day";
$activeMenu = "expenses";
ob_start(); ?>
<?php if ($all): ?><a class="button" href="expenses.php">Back to <?= date("F") ?></a><?php else: ?><?= month_stepper($month, $filters) ?><?php endif; ?>
<a class="button" href="?<?= e(http_build_query($here + ["export" => "csv"] + $filters)) ?>"><?= icon("download") ?>Export</a>
<?php
$pageActions = ob_get_clean();
ob_start();
?>
<section class="metrics" aria-label="Totals of this list">
  <?= metric("wallet", "Total", money($total), $filters ? "For the chosen filters" : "All of " . e(month_name($month)), "lead") ?>
  <?= metric("list", "Expenses", number_format(count($rows)), "On " . plural(count($days), "day", "days")) ?>
  <?= metric("top", "Largest", $largest ? money($largest["amount"]) : "–", $largest ? e($largest["category"]) . ", " . date("j M", strtotime($largest["expense_date"])) : "Nothing to show") ?>
  <?= metric("card", "Main payment method", $byMethod ? e(array_key_first($byMethod)) : "–", $byMethod ? money(reset($byMethod)) . ", " . round(reset($byMethod) / $total * 100) . "% of the total" : "Nothing to show") ?>
</section>

<section class="panel ledger">
  <form class="filters" method="get">
    <input type="hidden" name="<?= key($here) ?>" value="<?= e(reset($here)) ?>">
    <label class="find"><?= icon("search") ?><input type="search" name="q" value="<?= e($search) ?>" placeholder="Search this list" aria-label="Search this list"></label>
    <select name="category" aria-label="Category" data-submit>
      <option value="">All categories</option>
      <?php foreach ($monthCategories as $name): ?>
        <option <?= $name === $category ? "selected" : "" ?>><?= e($name) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="method" aria-label="Payment method" data-submit>
      <option value="">All methods</option>
      <?php foreach (METHODS as $name): ?>
        <option <?= $name === $method ? "selected" : "" ?>><?= $name ?></option>
      <?php endforeach; ?>
    </select>
    <?php if ($filters): ?><a class="button small" href="?<?= $all ? "" : "month=" . e($month) ?>">Clear filters</a><?php endif; ?>
    <p class="found"><?= plural(count($rows), "expense", "expenses") ?></p>
  </form>

  <?php if (!$rows): ?>
    <p class="none"><?= $all ? "Nothing matches in any month." : ($filters ? "Nothing matches in " . e(month_name($month)) . "." : "No expenses in " . e(month_name($month)) . ". Use “Add expense” to record one.") ?></p>
  <?php else: ?>
  <div class="table-scroll">
    <table class="expenses">
      <thead><tr><th scope="col">Category</th><th scope="col">Paid to</th><th scope="col">Method</th><th scope="col" class="end">Amount</th><th scope="col"><span class="hidden">Actions</span></th></tr></thead>
      <?php foreach ($days as $day => $list): ?>
        <tbody>
          <tr class="day">
            <th scope="rowgroup" colspan="3"><time datetime="<?= e($day) ?>"><b><?= date("d", strtotime($day)) ?></b><?= $day === date("Y-m-d") ? "Today" : date("l", strtotime($day)) ?><span><?= date($all ? "F Y" : "F", strtotime($day)) ?>, <?= plural(count($list), "expense", "expenses") ?></span></time></th>
            <td class="end"><?= money(array_sum(array_column($list, "amount"))) ?></td><td></td>
          </tr>
          <?php foreach ($list as $r): ?>
            <tr>
              <th scope="row"><div class="what"><?= category_tile($r["category"]) ?><span><strong><?= e($r["category"]) ?></strong><small><?= e($r["note"]) ?></small></span></div></th>
              <td><?= e($r["paid_to"] ?? "–") ?></td>
              <td><?= method_pill($r["method"]) ?></td>
              <td class="end strong"><?= money($r["amount"]) ?></td>
              <td class="tools">
                <button type="button" class="icon-button" title="Edit" aria-label="Edit <?= e($r["category"]) ?>, <?= money($r["amount"]) ?>"
                  data-edit="<?= e(json_encode($r)) ?>"><?= icon("edit") ?></button>
                <button type="button" class="icon-button remove" title="Delete" aria-label="Delete <?= e($r["category"]) ?>, <?= money($r["amount"]) ?>"
                  data-delete="<?= (int)$r["id"] ?>" data-text="<?= e($r["category"]) ?>, <?= money($r["amount"]) ?> on <?= date("j F Y", strtotime($day)) ?>"><?= icon("delete") ?></button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      <?php endforeach; ?>
    </table>
  </div>
  <?php endif; ?>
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
