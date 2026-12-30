<?php
$config = require __DIR__ . "/config.php";
date_default_timezone_set($config["TIMEZONE"]);

try {
  $pdo = new PDO(
    "mysql:host={$config["DB_HOST"]};dbname={$config["DB_NAME"]};charset=utf8mb4",
    $config["DB_USER"],
    $config["DB_PASS"],
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]
  );
  if (!$pdo->query("SHOW TABLES LIKE 'budgets'")->fetch()) require __DIR__ . "/upgrade.php";
} catch (PDOException $e) {
  // The details go to the server log, not to the visitor.
  error_log("Database connection failed: " . $e->getMessage());
  http_response_code(500);
  exit("The database is not available. Check that MySQL is running and that config.php has the right details.");
}
