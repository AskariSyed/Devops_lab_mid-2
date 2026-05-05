<?php
$name = htmlspecialchars($_GET['name'] ?? '');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Simple PHP App</title>
  <style>body{font-family:Arial,Helvetica,sans-serif;max-width:640px;margin:40px auto;padding:0 16px}</style>
</head>
<body>
  <h1>Simple PHP App</h1>
  <form method="get" action="">
    <input name="name" placeholder="Your name" />
    <button type="submit">Greet</button>
  </form>
  <?php if ($name): ?>
    <p><strong>Hello, <?php echo $name; ?>!</strong></p>
  <?php endif; ?>
  <p style="color:#666;font-size:90%;">PHP version: <?php echo phpversion(); ?></p>
</body>
</html>