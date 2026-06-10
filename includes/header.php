<?php
$activePage = $activePage ?? '';
$pageTitle = $pageTitle ?? 'School Fee Management';
?>
<!doctype html>
<html lang="th">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> | School Fee Management</title>
    <link rel="stylesheet" href="assets/css/styles.css">
  </head>
  <body>
    <div class="layout">
      <aside class="sidebar">
        <a class="brand" href="index.php">
          <span>SF</span>
          <strong>School Fee</strong>
        </a>
        <nav>
          <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>" href="index.php">Dashboard</a>
          <a class="<?= $activePage === 'invoices' ? 'active' : '' ?>" href="invoices.php">ใบแจ้งหนี้</a>
          <a class="<?= $activePage === 'payments' ? 'active' : '' ?>" href="payments.php">รับชำระเงิน</a>
          <a class="<?= $activePage === 'students' ? 'active' : '' ?>" href="students.php">นักเรียน</a>
          <a class="<?= $activePage === 'fees' ? 'active' : '' ?>" href="fees.php">ค่าธรรมเนียม</a>
          <a class="<?= $activePage === 'reports' ? 'active' : '' ?>" href="reports.php">รายงาน</a>
        </nav>
      </aside>
      <main class="content">
        <header class="topbar">
          <div>
            <p class="eyebrow">ระบบจัดการค่าเทอม / ค่าธรรมเนียม</p>
            <h1><?= h($pageTitle) ?></h1>
          </div>
          <div class="account">
            <span><?= h(current_user()['name'] ?? '') ?></span>
            <a href="logout.php">ออกจากระบบ</a>
          </div>
        </header>
