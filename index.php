<?php
require "db.php";
require "auth.php";
require "helpers.php";
require_login();

$today = date("Y-m-d");
$month = date("Y-m");
[$start, $end] = month_range($month);
$last = move_month($month, "-1");
[$lastStart, $lastEnd] = month_range($last);
// The same number of days last month, so the comparison is fair in the middle of a month.
$lastSameDay = min($lastEnd, $last . date("-d"));

$monthTotal = total_between($pdo, $start, $today);
$lastTotal  = total_between($pdo, $lastStart, $lastSameDay);
$todayTotal = total_between($pdo, $today, $today);
$change     = change($monthTotal, $lastTotal);
$categories = categories_between($pdo, $start, $today);
$biggest    = array_key_first($categories);

// Twelve months, ending with this one.
$months = [];
for ($i = 11; $i >= 0; $i--) $months[move_month($month, "-$i")] = 0.0;
$stmt = $pdo->prepare("
  SELECT DATE_FORMAT(expense_date, '%Y-%m') AS month, SUM(amount) AS total
  FROM expenses
  WHERE expense_date BETWEEN ? AND ?
  GROUP BY month
");
$stmt->execute([array_key_first($months) . "-01", $today]);
foreach ($stmt as $row) $months[$row["month"]] = (float)$row["total"];
$chart = [
  "currency" => $config["CURRENCY"],
  "months" => array_keys($months),
  "labels" => array_map(fn($m) => date("M", strtotime($m . "-01")), array_keys($months)),
  "names"  => array_map("month_name", array_keys($months)),
  "totals" => array_values($months),
];

$latest = $pdo->query("SELECT expense_date, category, paid_to, method, amount, note FROM expenses ORDER BY expense_date DESC, id DESC LIMIT 7")->fetchAll();

$budgets     = budgets($pdo);
$budgetTotal = array_sum($budgets);
$chart["budget"] = $budgetTotal;
$left        = $budgetTotal - $monthTotal;
$daysLeft    = date("t") - date("j");
$entries     = array_sum(array_column($categories, "entries"));

// The biggest seven categories get a slice each, the rest share one.
$slices = [];
foreach ($categories as $name => $c) {
  if (count($slices) < 7) $slices[] = ["name" => (string)$name, "total" => $c["total"], "color" => category_look($name)[1]];
  else $slices[7] = ["name" => "Other", "total" => ($slices[7]["total"] ?? 0) + $c["total"], "color" => "#a9b5af"];
}

// Budgets, the fullest first.
$watch = [];
foreach ($budgets as $name => $amount) {
  $spent = $categories[$name]["total"] ?? 0;
  $watch[] = ["name" => (string)$name, "spent" => $spent, "budget" => $amount, "used" => $amount > 0 ? $spent / $amount * 100 : 0, "state" => budget_state($spent, $amount)];
}
usort($watch, fn($a, $b) => $b["used"] <=> $a["used"]);
$over = count(array_filter($watch, fn($w) => $w["state"] === "over"));

$pageTitle  = "Overview";
$pageNote   = "What the gym spent in " . date("F") . ", and what is left";
$activeMenu = "overview";
$compare = $lastTotal > 0
  ? '<strong class="' . $change["class"] . '">' . ($change["text"] === "Same" ? "The same" : $change["text"]) . "</strong> from " . money($lastTotal) . " by " . date("j M", strtotime($lastSameDay))
  : "Nothing recorded for the same days last month";
ob_start();
?>
<section class="metrics" aria-label="This month">
  <?= metric("wallet", "Spent this month", money($monthTotal), $compare, "lead") ?>
  <?= $budgetTotal
    ? metric("budget", $left >= 0 ? "Left in the budget" : "Over the budget", money(abs($left)), "of " . money($budgetTotal) . ", " . plural($daysLeft, "day", "days") . " to go", $left >= 0 ? "" : "warn")
    : metric("budget", "Left in the budget", "–", '<a href="budgets.php">Set the first budget</a>') ?>
  <?= metric("trend", "Average per day", money($monthTotal / (int)date("j")), "Today: " . money($todayTotal)) ?>
  <?= metric("top", "Biggest category", $biggest === null ? "–" : e($biggest), $biggest === null ? "No expenses yet" : money($categories[$biggest]["total"]) . ", " . round($categories[$biggest]["total"] / $monthTotal * 100) . "% of the month") ?>
</section>

<div class="split">
  <section class="panel">
    <?= panel_head("report", "Last 12 months", "Click a month to open its report",
      '<ul class="legend"><li><i class="key-now"></i>This month</li><li><i class="key-past"></i>Before</li>' . ($budgetTotal ? '<li><i class="key-budget"></i>Budget now</li>' : "") . "</ul>") ?>
    <div class="chart"><canvas id="monthsChart" role="img" aria-label="Spending in each of the last 12 months"></canvas></div>
    <script type="application/json" id="chartData"><?= json_encode($chart, JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  </section>

  <section class="panel">
    <?= panel_head("tag", "Where it went", date("F") . ", by category") ?>
    <?php if (!$categories): ?>
      <p class="none">No expenses this month yet.</p>
    <?php else: ?>
      <div class="share-chart">
        <div class="ring"><canvas id="shareChart" role="img" aria-label="Share of each category"></canvas><p><strong><?= $entries ?></strong><?= $entries === 1 ? "expense" : "expenses" ?></p></div>
        <ul>
          <?php foreach ($slices as $slice): $share = $slice["total"] / $monthTotal * 100; ?>
            <li><i style="background:<?= $slice["color"] ?>"></i><?php if ($slice["name"] === "Other"): ?><span>Other</span><?php else: ?><a href="expenses.php?<?= e(http_build_query(["month" => $month, "category" => $slice["name"]])) ?>"><?= e($slice["name"]) ?></a><?php endif; ?><b><?= money($slice["total"]) ?></b><em><?= $share < 1 ? "<1" : round($share) ?>%</em></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <script type="application/json" id="shareData"><?= json_encode(array_values($slices), JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
    <?php endif; ?>
  </section>
</div>

<div class="split">
  <section class="panel">
    <?= panel_head("list", "Latest expenses", plural($entries, "expense", "expenses") . " in " . date("F"), '<a class="button small" href="expenses.php">All expenses</a>') ?>
    <?php if (!$latest): ?>
      <p class="none">Nothing here yet. Use “Add expense” to record the first one.</p>
    <?php else: ?>
      <div class="table-scroll">
        <table class="expenses">
          <thead><tr><th scope="col">Category</th><th scope="col">Paid to</th><th scope="col">Method</th><th scope="col">Date</th><th scope="col" class="end">Amount</th></tr></thead>
          <tbody>
            <?php foreach ($latest as $r): ?>
              <tr>
                <th scope="row"><div class="what"><?= category_tile($r["category"]) ?><span><strong><?= e($r["category"]) ?></strong><small><?= e($r["note"]) ?></small></span></div></th>
                <td><?= e($r["paid_to"] ?? "–") ?></td>
                <td><?= method_pill($r["method"]) ?></td>
                <td><time datetime="<?= e($r["expense_date"]) ?>"><?= date("D j M", strtotime($r["expense_date"])) ?></time></td>
                <td class="end strong"><?= money($r["amount"]) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <section class="panel">
    <?= panel_head("budget", "Budgets to watch", $over ? plural($over, "category is", "categories are") . " over" : "Nothing is over its budget", '<a class="button small" href="budgets.php">All budgets</a>') ?>
    <?php if (!$watch): ?>
      <p class="none">No budgets yet. Set one to see here when it is almost used.</p>
    <?php else: ?>
      <ul class="watch">
        <?php foreach (array_slice($watch, 0, 6) as $w): ?>
          <li class="<?= $w["state"] ?>">
            <?= category_tile($w["name"]) ?>
            <div>
              <p><strong><?= e($w["name"]) ?></strong><span><?= round($w["used"]) ?>%</span></p>
              <i class="bar <?= $w["state"] ?>" aria-hidden="true"><b style="width:<?= min(100, round($w["used"], 1)) ?>%"></b></i>
              <small><?= money($w["spent"]) ?> of <?= money($w["budget"]) ?><?php if ($w["state"] === "over"): ?>, <?= money($w["spent"] - $w["budget"]) ?> over<?php endif; ?></small>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>
<?php
$content = ob_get_clean();
$scripts = ["assets/chart.js"];
include "layout.php";
