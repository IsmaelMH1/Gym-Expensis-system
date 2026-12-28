<?php
// Settings. Change these to match your computer or server.
// An environment variable with the same name wins over the value here.
return [
  "DB_HOST"  => getenv("DB_HOST") ?: "localhost",
  "DB_NAME"  => getenv("DB_NAME") ?: "gym_expenses",
  "DB_USER"  => getenv("DB_USER") ?: "root",
  "DB_PASS"  => getenv("DB_PASS") ?: "",
  "CURRENCY" => "$",
  "TIMEZONE" => "Asia/Beirut",
];
