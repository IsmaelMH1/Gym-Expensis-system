<?php
// Creates the first account. It works only while there are no users.
require "db.php";
require "auth.php";
require "helpers.php";

if ($pdo->query("SELECT 1 FROM users LIMIT 1")->fetch()) {
  header("Location: login.php");
  exit;
}

$error = "";
$username = is_string($_POST["username"] ?? null) ? trim($_POST["username"]) : "";
$password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (!csrf_ok()) {
    $error = "The page was open too long. Please try again.";
  } elseif ($username === "" || mb_strlen($username) > 50 || strlen($password) < 8) {
    $error = "Enter a username and a password with at least 8 characters.";
  } else {
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
    $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
    log_in(["id" => $pdo->lastInsertId(), "username" => $username]);
  }
}

$title = "Create your account";
$intro = "This is the first account, so you only do this once.";
$button = "Create account";
$newAccount = true;
include "door.php";
