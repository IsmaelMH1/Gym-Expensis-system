<?php
// Brings a database from the first version up to date. db.php runs it once,
// when the budgets table is missing. It only adds: no expense is changed.
if ($pdo->query("SHOW TABLES LIKE 'expenses'")->fetch()) {
  $columns = $pdo->query("SHOW COLUMNS FROM expenses")->fetchAll(PDO::FETCH_COLUMN);
  if (!in_array("paid_to", $columns)) $pdo->exec("ALTER TABLE expenses ADD paid_to VARCHAR(100) NULL AFTER category");
  if (!in_array("method", $columns)) $pdo->exec("ALTER TABLE expenses ADD method VARCHAR(20) NULL AFTER paid_to");
  $pdo->exec("
    CREATE TABLE IF NOT EXISTS budgets (
      category VARCHAR(100) PRIMARY KEY,
      amount DECIMAL(10,2) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  ");
}
