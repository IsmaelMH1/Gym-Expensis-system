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

const METHODS = ["Cash", "Card", "Bank transfer"];

// category => monthly budget
function budgets($pdo) {
  $list = [];
  foreach ($pdo->query("SELECT category, amount FROM budgets ORDER BY amount DESC") as $row) $list[$row["category"]] = (float)$row["amount"];
  return $list;
}

// How much of a budget is used: "ok", "near" from 85%, "over" above 100%. Exactly 100% is fine, like rent.
function budget_state($spent, $budget) {
  if ($budget <= 0) return "ok";
  $used = $spent / $budget;
  return $used > 1 ? "over" : ($used >= 0.85 && $used < 1 ? "near" : "ok");
}

// The icon and color of a category. A name that is not listed gets a color of its own.
function category_look($name) {
  $looks = [
    "staff" => ["people", "#1f7a55"], "salaries" => ["people", "#1f7a55"], "rent" => ["home", "#3b6cb4"],
    "electricity" => ["bolt", "#c98a0c"], "water" => ["drop", "#2b8fb8"], "maintenance" => ["wrench", "#c25a34"],
    "equipment" => ["dumbbell", "#4f6272"], "supplements" => ["jar", "#8455b0"], "cleaning" => ["spray", "#1f93a3"],
    "marketing" => ["megaphone", "#c24672"], "drinks" => ["cup", "#6b8e23"], "internet" => ["wifi", "#5b58c4"],
  ];
  $colors = ["#a0522d", "#2f6f8f", "#8a6d1f", "#7a4b8c", "#3f7f6f", "#b04a5a"];
  return $looks[mb_strtolower(trim($name))] ?? ["tag", $colors[abs(crc32(mb_strtolower($name))) % count($colors)]];
}

function category_tile($name) {
  [$iconName, $color] = category_look($name);
  return '<span class="tile" style="--tone:' . $color . '">' . icon($iconName) . "</span>";
}

function method_pill($method) {
  if (!$method) return '<span class="quiet">–</span>';
  $icons = ["Cash" => "cash", "Card" => "card", "Bank transfer" => "bank"];
  return '<span class="pill">' . icon($icons[$method] ?? "cash") . e($method) . "</span>";
}

// One number with an icon, a label and a line of detail. $detail is HTML.
function metric($iconName, $label, $value, $detail, $class = "") {
  return '<article class="metric ' . $class . '"><span class="metric-icon">' . icon($iconName) . "</span><div><h2>" . e($label) . "</h2><p class=\"value\">$value</p><p class=\"detail\">$detail</p></div></article>";
}

function panel_head($iconName, $title, $note, $side = "") {
  return '<header class="panel-head"><span class="panel-icon">' . icon($iconName) . "</span><div><h2>" . e($title) . "</h2><p>" . e($note) . "</p></div>$side</header>";
}

function plural($count, $one, $many) {
  return number_format($count) . " " . ($count == 1 ? $one : $many);
}

function icon($name) {
  $paths = [
    "overview" => "M4 13h6V4H4zM14 20h6v-9h-6zM4 20h6v-3H4zM14 7h6V4h-6z",
    "list"     => "M6 3h12v18l-3-2-3 2-3-2-3 2zM9.5 8h5M9.5 12h5",
    "budget"   => "M12 21a9 9 0 1 0-9-9M12 12V3M12 12l6.5 6.2",
    "report"   => "M6 3h8l5 5v13H6zM14 3v5h5M9.5 17v-3M12.5 17v-6M15.5 17v-2",
    "out"      => "M14 4H5v16h9M10 12h10M16.5 8.5 20 12l-3.5 3.5",
    "plus"     => "M12 5v14M5 12h14",
    "left"     => "M14.5 6l-6 6 6 6",
    "right"    => "M9.5 6l6 6-6 6",
    "download" => "M12 4v11M7.5 11l4.5 4.5 4.5-4.5M4 20h16",
    "print"    => "M7 9V4h10v5M7 17H4V9h16v8h-3M7 14h10v6H7z",
    "edit"     => "M4 20l1-4.5L16 4.5l3.5 3.5L8.5 19zM14 6.5l3.5 3.5",
    "delete"   => "M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13",
    "search"   => "M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14zM16 16l4.5 4.5",
    "calendar" => "M4 6h16v14H4zM4 10.5h16M8 3.5v4M16 3.5v4",
    "wallet"   => "M4 7h15a1 1 0 0 1 1 1v11H5a1 1 0 0 1-1-1zM4 7l11-3v3M16 13.5h.01",
    "trend"    => "M4 17l5.5-6 4 3.5L20 7M15 7h5v5",
    "top"      => "M12 20V5M6 11l6-6 6 6",
    "check"    => "M5 12.5l4.5 4.5L19 7.5",
    "alert"    => "M12 4 2.8 20h18.4zM12 10v4.5M12 17.4h.01",
    "cash"     => "M3 7h18v10H3zM12 14.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5zM6 10v4M18 10v4",
    "card"     => "M3 6h18v12H3zM3 10h18M7 14.5h3",
    "bank"     => "M4 9l8-5 8 5zM6 9v8M10 9v8M14 9v8M18 9v8M4 20h16",
    "people"   => "M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zM3 20c0-3.5 2.5-6 6-6s6 2.5 6 6M16 4.5a3.5 3.5 0 0 1 0 6.5M18 14.5c2 .8 3 2.8 3 5.5",
    "home"     => "M4 11l8-7 8 7v9h-5v-6H9v6H4z",
    "bolt"     => "M13 3 5 14h6l-1 7 8-11h-6z",
    "drop"     => "M12 3.5c3.5 4.3 6 7 6 10.500a6 6 0 0 1-12 0c0-3.500 2.500-6.200 6-10.500z",
    "wrench"   => "M20 7.500a5 5 0 0 1-6.700 5.700L7 19.500 4.500 17l6.300-6.300A5 5 0 0 1 16.500 4L13.800 6.700l.8 2.700 2.700.8z",
    "dumbbell" => "M3 10v4M6 7v10M18 7v10M21 10v4M6 12h12",
    "jar"      => "M8 3h8v4H8zM6 7h12v14H6zM6 12h12M6 17h12",
    "spray"    => "M7 11h7v10H7zM8.500 11V7h4v4M8.500 7V4H15l2 2M20 4h.01M20 8h.01M18.500 11h.01",
    "megaphone"=> "M4 10v4h4l9 5V5l-9 5zM8 14l1.500 6h3L11 15.500M20 10v4",
    "cup"      => "M6 7h12l-1.500 14h-9zM5 7h14M12 7l1.500-4H16",
    "wifi"     => "M3 9.500a13 13 0 0 1 18 0M6.500 13a8 8 0 0 1 11 0M9.700 16.300a3.500 3.500 0 0 1 4.600 0M12 19.500h.01",
    "tag"      => "M4 4h8l8 8-8 8-8-8zM8 8h.01",
  ];
  return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="' . ($paths[$name] ?? $paths["tag"]) . '"/></svg>';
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
