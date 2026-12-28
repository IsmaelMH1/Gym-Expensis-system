<?php
require "db.php";
require "auth.php";
require "helpers.php";

if (!empty($_SESSION["user_id"])) {
  header("Location: index.php");
  exit;
}
if (!$pdo->query("SELECT 1 FROM users LIMIT 1")->fetch()) {
  header("Location: setup.php");
  exit;
}

$error = "";
$username = is_string($_POST["username"] ?? null) ? trim($_POST["username"]) : "";
$password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
  $stmt->execute([$username]);
  $user = $stmt->fetch();

  if (!csrf_ok()) {
    $error = "The page was open too long. Please log in again.";
  } elseif ($user && password_verify($password, $user["password_hash"])) {
    log_in($user);
  } else {
    $error = "Wrong username or password.";
  }
}

$title = "Log in";
$intro = "Use your gym account to continue.";
$button = "Log in";
$newAccount = false;
include "door.php";
