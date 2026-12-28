<?php
function e($text) {
  return htmlspecialchars((string)$text, ENT_QUOTES);
}

function money($amount) {
  global $config;
  return e($config["CURRENCY"]) . number_format((float)$amount, 2);
}

// The month in the address, or this month when it is missing or not real.
function chosen_month() {
  $month = $_GET["month"] ?? "";
  return is_string($month) && preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', $month) ? $month : date("Y-m");
}

function month_range($month) {
  return [$month . "-01", date("Y-m-t", strtotime($month . "-01"))];
}

function move_month($month, $step) {
  return date("Y-m", strtotime("$month-01 $step month"));
}

function month_name($month) {
  return date("F Y", strtotime($month . "-01"));
}

function total_between($pdo, $from, $to) {
  $stmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE expense_date BETWEEN ? AND ?");
  $stmt->execute([$from, $to]);
  return (float)$stmt->fetchColumn();
}

// category => ["total" => ..., "entries" => ...], biggest first
function categories_between($pdo, $from, $to) {
  $stmt = $pdo->prepare("
    SELECT category, SUM(amount) AS total, COUNT(*) AS entries
    FROM expenses
    WHERE expense_date BETWEEN ? AND ?
    GROUP BY category
    ORDER BY total DESC
  ");
  $stmt->execute([$from, $to]);
  $list = [];
  foreach ($stmt as $row) {
    $list[$row["category"]] = ["total" => (float)$row["total"], "entries" => (int)$row["entries"]];
  }
  return $list;
}

// Spending more is marked "up", spending less "down".
function change($now, $before) {
  if ($before <= 0) return ["text" => $now > 0 ? "New" : "–", "class" => ""];
  $percent = (int)round(($now - $before) / $before * 100);
  if ($percent === 0) return ["text" => "Same", "class" => ""];
  return ["text" => ($percent > 0 ? "+" : "−") . abs($percent) . "%", "class" => $percent > 0 ? "up" : "down"];
}

function send_csv($name, $head, $rows) {
  header("Content-Type: text/csv; charset=utf-8");
  header("Content-Disposition: attachment; filename=\"$name\"");
  $out = fopen("php://output", "w");
  fwrite($out, "\xEF\xBB\xBF"); // lets Excel read Arabic and accented letters
  foreach ([$head, ...$rows] as $row) {
    // Text that starts like a formula gets an apostrophe, so Excel never runs it.
    $row = array_map(fn($cell) => is_string($cell) && preg_match('/^[=+\-@\t\r]/', $cell) ? "'" . $cell : $cell, $row);
    fputcsv($out, $row, ",", '"', "");
  }
  fclose($out);
  exit;
}

function icon($name) {
  $paths = [
    "overview" => "M4 13h6V4H4zM14 20h6v-9h-6zM4 20h6v-3H4zM14 7h6V4h-6z",
    "list"     => "M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01",
    "report"   => "M6 3h8l5 5v13H6zM14 3v5h5M9.5 17v-3M12.5 17v-6M15.5 17v-2",
    "out"      => "M14 4H5v16h9M10 12h10M16.5 8.5 20 12l-3.5 3.5",
    "plus"     => "M12 5v14M5 12h14",
    "left"     => "M14.5 6l-6 6 6 6",
    "right"    => "M9.5 6l6 6-6 6",
    "download" => "M12 4v11M7.5 11l4.5 4.5 4.5-4.5M4 20h16",
    "print"    => "M7 9V4h10v5M7 17H4V9h16v8h-3M7 14h10v6H7z",
    "edit"     => "M4 20l1-4.5L16 4.5l3.5 3.5L8.5 19zM14 6.5l3.5 3.5",
    "delete"   => "M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13",
  ];
  return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="' . $paths[$name] . '"/></svg>';
}

// Previous month, month picker, next month. $extra keeps the other filters.
function month_stepper($month, $extra = []) {
  $link = fn($step) => "?" . e(http_build_query(["month" => move_month($month, sprintf("%+d", $step))] + $extra));
  ob_start(); ?>
  <form class="stepper" method="get">
    <a href="<?= $link(-1) ?>" aria-label="Previous month"><?= icon("left") ?></a>
    <input type="month" name="month" value="<?= e($month) ?>" min="2000-01" max="2099-12" aria-label="Choose a month" data-submit>
    <?php foreach ($extra as $name => $value): ?><input type="hidden" name="<?= e($name) ?>" value="<?= e($value) ?>"><?php endforeach; ?>
    <a href="<?= $link(+1) ?>" aria-label="Next month"><?= icon("right") ?></a>
  </form>
  <?php return ob_get_clean();
}
