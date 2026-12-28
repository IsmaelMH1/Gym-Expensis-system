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

$latest = $pdo->query("SELECT expense_date, category, amount, note FROM expenses ORDER BY expense_date DESC, id DESC LIMIT 6")->fetchAll();

$pageTitle  = "Overview";
$pageNote   = date("l, j F Y");
$activeMenu = "overview";
ob_start();
?>
<section class="panel lead" aria-label="This month">
  <div class="lead-total">
    <h2>Spent in <?= date("F") ?></h2>
    <p class="big"><?= money($monthTotal) ?></p>
    <?php if ($lastTotal > 0): ?>
      <p><strong class="<?= $change["class"] ?>"><?= $change["text"] === "Same" ? "The same" : $change["text"] ?></strong>
      compared with <?= money($lastTotal) ?> by <?= date("j F", strtotime($lastSameDay)) ?></p>
    <?php else: ?>
      <p>Nothing recorded for the same days last month</p>
    <?php endif; ?>
  </div>
  <dl class="facts">
    <div><dt>Today</dt><dd><?= money($todayTotal) ?></dd></div>
    <div><dt>Average per day</dt><dd><?= money($monthTotal / (int)date("j")) ?></dd></div>
    <div><dt>Biggest category</dt><dd><?= $biggest === null ? "–" : e($biggest) ?></dd></div>
  </dl>
</section>

<div class="split">
  <section class="panel">
    <h2>Last 12 months</h2>
    <div class="chart"><canvas id="monthsChart" role="img" aria-label="Spending in each of the last 12 months"></canvas></div>
    <script type="application/json" id="chartData"><?= json_encode($chart, JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  </section>

  <section class="panel">
    <h2>Where it went in <?= date("F") ?></h2>
    <?php if (!$categories): ?>
      <p class="none">No expenses this month yet.</p>
    <?php else: ?>
      <ul class="shares">
        <?php foreach (array_slice($categories, 0, 7, true) as $name => $c): $share = $c["total"] / $monthTotal * 100; ?>
          <li>
            <a href="expenses.php?<?= e(http_build_query(["month" => $month, "category" => $name])) ?>"><?= e($name) ?></a>
            <span><?= money($c["total"]) ?></span>
            <i aria-hidden="true"><b style="width:<?= round($c["total"] / reset($categories)["total"] * 100, 1) ?>%"></b></i>
            <em><?= $share < 1 ? "<1" : round($share) ?>%</em>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php if (count($categories) > 7): ?><a class="more" href="monthly.php">All <?= count($categories) ?> categories</a><?php endif; ?>
    <?php endif; ?>
  </section>
</div>

<section class="panel">
  <div class="panel-head"><h2>Latest expenses</h2><a class="more" href="expenses.php">All expenses</a></div>
  <?php if (!$latest): ?>
    <p class="none">Nothing here yet. Use “Add expense” to record the first one.</p>
  <?php else: ?>
    <ul class="entries">
      <?php foreach ($latest as $r): ?>
        <li>
          <time datetime="<?= e($r["expense_date"]) ?>"><?= date("j M", strtotime($r["expense_date"])) ?></time>
          <strong><?= e($r["category"]) ?></strong>
          <span class="note"><?= e($r["note"]) ?></span>
          <span class="amount"><?= money($r["amount"]) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
<?php
$content = ob_get_clean();
$scripts = ["assets/chart.js"];
include "layout.php";
