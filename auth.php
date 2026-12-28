<?php
if (session_status() === PHP_SESSION_NONE) {
  session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
  ]);
  session_start();
}

function require_login() {
  if (empty($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
  }
}

function log_in($user) {
  session_regenerate_id(true);
  $_SESSION["user_id"] = $user["id"];
  $_SESSION["username"] = $user["username"];
  header("Location: index.php");
  exit;
}

// Every form that changes something carries this token, so another website cannot send it.
function csrf_field() {
  $_SESSION["csrf"] ??= bin2hex(random_bytes(32));
  return '<input type="hidden" name="csrf" value="' . $_SESSION["csrf"] . '">';
}

function csrf_ok() {
  return is_string($_POST["csrf"] ?? null) && hash_equals($_SESSION["csrf"] ?? "", $_POST["csrf"]) && !empty($_SESSION["csrf"]);
}

// A message shown once, on the next page.
function flash($text, $type = "good") {
  $_SESSION["flash"] = ["text" => $text, "type" => $type];
}
