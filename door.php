<?php
// The frame around the login page and the first-account page.
// A page sets $title, $intro, $button, $error and $newAccount.
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?>, Fitness One Gym</title>
  <link rel="icon" href="assets/logo.svg">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="door">
  <main>
    <div class="brand"><img src="assets/logo.svg" alt="" width="38" height="38"><span><strong>Fitness One Gym</strong>Expenses</span></div>
    <form method="post">
      <?= csrf_field() ?>
      <h1><?= e($title) ?></h1>
      <p><?= e($intro) ?></p>
      <?php if ($error): ?><p class="message bad" role="alert"><?= e($error) ?></p><?php endif; ?>
      <label>Username<input name="username" value="<?= e($username) ?>" autocomplete="username" maxlength="50" required autofocus></label>
      <label>Password<input name="password" type="password" autocomplete="<?= $newAccount ? "new-password" : "current-password" ?>" <?= $newAccount ? 'minlength="8"' : "" ?> required><?php if ($newAccount): ?><small>At least 8 characters</small><?php endif; ?></label>
      <button class="button primary" type="submit"><?= e($button) ?></button>
    </form>
    <footer>Developed by Ismael Mohammad Raouf Hijazi</footer>
  </main>
  <div class="door-side" aria-hidden="true">
    <p>Know what the gym spends, every day.</p>
    <div class="door-bars"><?php foreach ([34, 48, 41, 57, 52, 66, 60, 74, 63, 82, 71, 96] as $height): ?><i style="height:<?= $height ?>%"></i><?php endforeach; ?></div>
  </div>
</body>
</html>
