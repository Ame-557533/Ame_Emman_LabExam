<?php require 'functions.php';
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; } ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Welcome</title><link rel="stylesheet" href="style.css"></head><body>
<div class="card"><h1>Welcome!</h1>
<div class="alert success">Login successful. Hello, <?= clean($_SESSION['user']['name']) ?>!</div>
<p class="center"><?= clean($_SESSION['user']['email']) ?></p>
<a class="btn" href="logout.php">Logout</a></div></body></html>
