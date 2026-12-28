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

$pageTitle  = "Monthly report";
$pageNote   = month_name($month);
$activeMenu = "monthly";
ob_start(); ?>
<?= month_stepper($month) ?>
<a class="button" href="?month=<?= e($month) ?>&amp;export=csv"><?= icon("download") ?>Export</a>
<button class="button" type="button" data-print><?= icon("print") ?>Print or PDF</button>
<?php
$pageActions = ob_get_clean();
ob_start();
?>
<section class="panel report">
  <?php if (!$names): ?>
    <p class="none">No expenses in <?= e(month_name($month)) ?> or the month before.</p>
  <?php else: $change = change($total, $beforeTotal); ?>
    <div class="table-scroll">
      <table>
        <thead>
          <tr><th scope="col">Category</th><th scope="col">Share</th><th scope="col">Entries</th><th scope="col"><?= date("F", strtotime($start)) ?></th><th scope="col"><?= date("F", strtotime($lastStart)) ?></th><th scope="col">Change</th></tr>
        </thead>
        <tbody>
          <?php foreach ($names as $name):
            $row = $now[$name] ?? ["total" => 0, "entries" => 0];
            $old = $before[$name]["total"] ?? 0;
            $c = change($row["total"], $old);
            $share = $total ? $row["total"] / $total * 100 : 0; ?>
            <tr>
              <th scope="row"><a href="expenses.php?<?= e(http_build_query(["month" => $month, "category" => $name])) ?>"><?= e($name) ?></a></th>
              <td><div class="share"><i aria-hidden="true"><b style="width:<?= round($share, 1) ?>%"></b></i><?= number_format($share, 1) ?>%</div></td>
              <td><?= $row["entries"] ?></td>
              <td class="strong"><?= money($row["total"]) ?></td>
              <td><?= $old ? money($old) : "–" ?></td>
              <td class="<?= $c["class"] ?>"><?= $c["text"] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr><th scope="row">Total</th><td></td><td><?= array_sum(array_column($now, "entries")) ?></td><td class="strong"><?= money($total) ?></td><td><?= money($beforeTotal) ?></td><td class="<?= $change["class"] ?>"><?= $change["text"] ?></td></tr>
        </tfoot>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php if ($month === date("Y-m")): ?><p class="foot-note"><?= e(month_name($month)) ?> is not finished, so its totals can still grow.</p><?php endif; ?>
<?php
$content = ob_get_clean();
include "layout.php";
