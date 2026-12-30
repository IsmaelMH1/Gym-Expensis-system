<?php
require "db.php";
require "auth.php";
require "helpers.php";
require_login();

$month = chosen_month();
[$start, $end] = month_range($month);
$last = move_month($month, "-1");
[$lastStart, $lastEnd] = month_range($last);

$now    = categories_between($pdo, $start, $end);
$before = categories_between($pdo, $lastStart, $lastEnd);
$total       = array_sum(array_column($now, "total"));
$beforeTotal = array_sum(array_column($before, "total"));

// Categories with spending last month and none this month stay in the table.
$names = array_keys($now + $before);

if (($_GET["export"] ?? "") === "csv") {
  $rows = array_map(fn($n) => [(string)$n, $now[$n]["entries"] ?? 0, $now[$n]["total"] ?? 0, $before[$n]["total"] ?? 0], $names);
  $rows[] = ["Total", array_sum(array_column($now, "entries")), $total, $beforeTotal];
  send_csv("expenses-report-$month.csv", ["Category", "Entries", month_name($month), month_name($last)], $rows);
}

$budgets = budgets($pdo);
$budgetTotal = array_sum($budgets);
$entries = array_sum(array_column($now, "entries"));
$stmt = $pdo->prepare("SELECT method, SUM(amount) AS total, COUNT(*) AS entries FROM expenses WHERE expense_date BETWEEN ? AND ? GROUP BY method ORDER BY total DESC");
$stmt->execute([$start, $end]);
$methods = $stmt->fetchAll();
$stmt = $pdo->prepare("SELECT paid_to, SUM(amount) AS total, COUNT(*) AS entries FROM expenses WHERE expense_date BETWEEN ? AND ? AND paid_to IS NOT NULL GROUP BY paid_to ORDER BY total DESC LIMIT 5");
$stmt->execute([$start, $end]);
$payees = $stmt->fetchAll();
$isNow = $month === date("Y-m");

$pageTitle  = "Monthly report";
$pageNote   = month_name($month) . ($isNow ? ", still open: the totals can grow" : ", compared with " . date("F", strtotime($lastStart)));
$activeMenu = "monthly";
ob_start(); ?>
<?= month_stepper($month) ?>
<a class="button" href="?month=<?= e($month) ?>&amp;export=csv"><?= icon("download") ?>Export</a>
<button class="button" type="button" data-print><?= icon("print") ?>Print or PDF</button>
<?php
$pageActions = ob_get_clean();
ob_start();
?>
<?php if (!$names): ?>
  <section class="panel"><p class="none">No expenses in <?= e(month_name($month)) ?> or the month before.</p></section>
<?php else: $change = change($total, $beforeTotal); $diff = $total - $beforeTotal; ?>
<section class="metrics" aria-label="Summary">
  <?= metric("wallet", "Total spent", money($total), $beforeTotal ? '<strong class="' . $change["class"] . '">' . ($change["text"] === "Same" ? "About the same" : $change["text"]) . "</strong> from " . date("F", strtotime($lastStart)) : "Nothing the month before", "lead") ?>
  <?= metric("trend", $diff > 0 ? "More than " . date("F", strtotime($lastStart)) : "Less than " . date("F", strtotime($lastStart)), money(abs($diff)), date("F", strtotime($lastStart)) . " was " . money($beforeTotal)) ?>
  <?= metric("list", "Expenses", number_format($entries), $entries ? money($total / $entries) . " on average" : "Nothing recorded") ?>
  <?= $budgetTotal
    ? metric("budget", "Budget used", round($total / $budgetTotal * 100) . "%", ($total > $budgetTotal ? money($total - $budgetTotal) . " over " : money($budgetTotal - $total) . " left of ") . money($budgetTotal), $total > $budgetTotal ? "warn" : "")
    : metric("budget", "Budget used", "–", '<a href="budgets.php">Set the first budget</a>') ?>
</section>

<section class="panel report">
  <?= panel_head("tag", "By category", "Share of the month, change and budget", '<span class="count">' . plural(count($now), "category", "categories") . "</span>") ?>
  <div class="table-scroll">
    <table>
      <thead>
        <tr><th scope="col">Category</th><th scope="col">Share</th><th scope="col" class="end">Entries</th><th scope="col" class="end"><?= date("F", strtotime($start)) ?></th><th scope="col" class="end"><?= date("F", strtotime($lastStart)) ?></th><th scope="col" class="end">Change</th><th scope="col" class="end">Budget</th></tr>
      </thead>
      <tbody>
        <?php foreach ($names as $name):
          $row = $now[$name] ?? ["total" => 0, "entries" => 0];
          $old = $before[$name]["total"] ?? 0;
          $c = change($row["total"], $old);
          $share = $total ? $row["total"] / $total * 100 : 0;
          $budget = $budgets[$name] ?? 0;
          $state = budget_state($row["total"], $budget); ?>
          <tr>
            <th scope="row"><div class="what"><?= category_tile($name) ?><a href="expenses.php?<?= e(http_build_query(["month" => $month, "category" => $name])) ?>"><?= e($name) ?></a></div></th>
            <td><div class="share"><i class="bar" aria-hidden="true"><b style="width:<?= round($share, 1) ?>%;background:<?= category_look($name)[1] ?>"></b></i><?= number_format($share, 1) ?>%</div></td>
            <td class="end"><?= $row["entries"] ?></td>
            <td class="end strong"><?= money($row["total"]) ?></td>
            <td class="end"><?= $old ? money($old) : "–" ?></td>
            <td class="end"><span class="change <?= $c["class"] ?>"><?= $c["text"] ?></span></td>
            <td class="end"><?php if ($budget): ?><span class="state <?= $state ?>"><?= round($row["total"] / $budget * 100) ?>% used</span><?php else: ?>–<?php endif; ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr><th scope="row">Total</th><td></td><td class="end"><?= $entries ?></td><td class="end strong"><?= money($total) ?></td><td class="end"><?= money($beforeTotal) ?></td><td class="end"><span class="change <?= $change["class"] ?>"><?= $change["text"] ?></span></td><td class="end"><?= $budgetTotal ? round($total / $budgetTotal * 100) . "% used" : "–" ?></td></tr>
      </tfoot>
    </table>
  </div>
</section>

<div class="halves">
  <section class="panel">
    <?= panel_head("card", "How it was paid", "Cash, card and bank transfer") ?>
    <ul class="ranked">
      <?php foreach ($methods as $m): ?>
        <li><p><strong><?= e($m["method"] ?? "Not recorded") ?></strong><span><?= plural($m["entries"], "expense", "expenses") ?></span><b><?= money($m["total"]) ?></b></p><i class="bar" aria-hidden="true"><b style="width:<?= round($m["total"] / $total * 100, 1) ?>%"></b></i></li>
      <?php endforeach; ?>
    </ul>
  </section>
  <section class="panel">
    <?= panel_head("people", "Paid the most to", "The five biggest suppliers of the month") ?>
    <?php if (!$payees): ?><p class="none">No supplier was recorded this month.</p><?php endif; ?>
    <ul class="ranked">
      <?php foreach ($payees as $p): ?>
        <li><p><strong><?= e($p["paid_to"]) ?></strong><span><?= plural($p["entries"], "payment", "payments") ?></span><b><?= money($p["total"]) ?></b></p><i class="bar" aria-hidden="true"><b style="width:<?= round($p["total"] / $payees[0]["total"] * 100, 1) ?>%"></b></i></li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>
<?php endif; ?>
<?php
$content = ob_get_clean();
include "layout.php";
