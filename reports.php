<?php

require_once __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = 'รายงานการชำระเงิน';
$activePage = 'reports';

$rows = $pdo->query('
    SELECT s.student_code, s.first_name, s.last_name, s.classroom,
           COALESCE(SUM(i.total_amount), 0) AS total_amount,
           COALESCE(SUM(paid.total_paid), 0) AS paid_amount
    FROM students s
    LEFT JOIN invoices i ON i.student_id = s.id
    LEFT JOIN (
        SELECT invoice_id, SUM(amount) AS total_paid
        FROM payments
        GROUP BY invoice_id
    ) paid ON paid.invoice_id = i.id
    GROUP BY s.id
    ORDER BY s.classroom, s.student_code
')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="card">
  <h2>สรุปยอดค้างชำระรายนักเรียน</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>รหัส</th><th>นักเรียน</th><th>ห้อง</th><th>ยอดเรียกเก็บ</th><th>ชำระแล้ว</th><th>คงเหลือ</th><th>สถานะ</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <?php
            $total = (float) $row['total_amount'];
            $paid = (float) $row['paid_amount'];
            $balance = max(0, $total - $paid);
            $status = invoice_status($total, $paid);
          ?>
          <tr>
            <td><?= h($row['student_code']) ?></td>
            <td><?= h($row['first_name'] . ' ' . $row['last_name']) ?></td>
            <td><?= h($row['classroom']) ?></td>
            <td><?= money($total) ?></td>
            <td><?= money($paid) ?></td>
            <td class="<?= $balance > 0 ? 'danger' : 'success' ?>"><?= money($balance) ?></td>
            <td><span class="badge <?= status_class($status) ?>"><?= status_label($status) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
