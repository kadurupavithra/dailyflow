<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'DailyFlow';
$today = date('l, F j, Y');
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($pageTitle) ?> — DailyFlow</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head><body>
<div class="shell">
<header class="topbar">
 <a class="brand" href="index.php"><span class="brand-icon">✓</span><span>DailyFlow</span></a>
 <nav><a href="index.php">Today</a><a href="weekly_report.php">Weekly report</a><a href="monthly_report.php">Monthly report</a></nav>
</header>
<main class="main">
<div class="page-heading"><div><h1><?= h($pageTitle) ?></h1><p><?= h($today) ?></p></div><a class="btn btn-light" href="index.php#activity-form">＋ Add activity</a></div>
<?php if (!empty($_SESSION['flash'])): ?><div class="notice"><?= h($_SESSION['flash']) ?></div><?php unset($_SESSION['flash']); endif; ?>
