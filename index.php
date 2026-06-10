<?php

require_once __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';

$studentCount = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$invoiceCount = (int) $pdo->query('SELECT COUNT(*) FROM invoices')->fetchColumn();
$totalAmount = (float) $pdo->query('SELECT COALESCE(SUM(total_amount), 0) FROM invoices')->fetchColumn();
$paidAmount = (float) $pdo->query('SELECT COALESCE(SUM(amount), 0) FROM payments')->fetchColumn();

$recent = $pdo->query('
    SELECT i.invoice_no, i.total_amount, i.due_date, s.student_code, s.first_name, s.last_name,
           COALESCE(SUM(p.amount), 0) AS paid_amount
    FROM invoices i
    JOIN students s ON s.id = i.student_id
    LEFT JOIN payments p ON p.invoice_id = i.id
    GROUP BY i.id
    ORDER BY i.id DESC
    LIMIT 8
')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="grid stats-grid">
  <article class="card stat"><span>นักเรียน</span><strong><?= $studentCount ?></strong></article>
  <article class="card stat"><span>ใบแจ้งหนี้</span><strong><?= $invoiceCount ?></strong></article>
  <article class="card stat"><span>ยอดเรียกเก็บ</span><strong><?= money($totalAmount) ?></strong></article>
  <article class="card stat"><span>ชำระแล้ว</span><strong><?= money($paidAmount) ?></strong></article>
</section>

<section class="card" style="margin-top: 16px;">
  <h2>ใบแจ้งหนี้ล่าสุด</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>เลขที่</th><th>นักเรียน</th><th>ยอดรวม</th><th>ชำระแล้ว</th><th>สถานะ</th><th>กำหนดชำระ</th></tr></thead>
      <tbody>
        <?php foreach ($recent as $row): ?>
          <?php
            $status = invoice_status((float) $row['total_amount'], (float) $row['paid_amount']);
            if ($status !== 'paid' && $row['due_date'] < date('Y-m-d')) $status = 'overdue';
          ?>
          <tr>
            <td><?= h($row['invoice_no']) ?></td>
            <td><?= h($row['student_code'] . ' - ' . $row['first_name'] . ' ' . $row['last_name']) ?></td>
            <td><?= money((float) $row['total_amount']) ?></td>
            <td><?= money((float) $row['paid_amount']) ?></td>
            <td><span class="badge <?= status_class($status) ?>"><?= status_label($status) ?></span></td>
            <td><?= h($row['due_date']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
