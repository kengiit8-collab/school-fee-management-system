<?php

require_once __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = 'รับชำระเงิน';
$activePage = 'payments';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $statement = $pdo->prepare('INSERT INTO payments (invoice_id, payment_date, amount, payment_method, receipt_no, recorded_by) VALUES (?, ?, ?, ?, ?, ?)');
    $statement->execute([
        (int) ($_POST['invoice_id'] ?? 0),
        $_POST['payment_date'] ?? date('Y-m-d'),
        (float) ($_POST['amount'] ?? 0),
        trim($_POST['payment_method'] ?? ''),
        'RCPT' . date('YmdHis'),
        current_user()['id'],
    ]);
    $message = 'บันทึกการชำระเงินเรียบร้อยแล้ว';
}

$invoices = $pdo->query('
    SELECT i.id, i.invoice_no, i.total_amount, s.student_code, s.first_name, s.last_name,
           COALESCE(SUM(p.amount), 0) AS paid_amount
    FROM invoices i
    JOIN students s ON s.id = i.student_id
    LEFT JOIN payments p ON p.invoice_id = i.id
    GROUP BY i.id
    HAVING paid_amount < i.total_amount
    ORDER BY i.id DESC
')->fetchAll();

$payments = $pdo->query('
    SELECT p.*, i.invoice_no, s.student_code, s.first_name, s.last_name
    FROM payments p
    JOIN invoices i ON i.id = p.invoice_id
    JOIN students s ON s.id = i.student_id
    ORDER BY p.id DESC
    LIMIT 20
')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<?php if ($message): ?><div class="notice"><?= h($message) ?></div><?php endif; ?>
<section class="grid split-grid">
  <article class="card">
    <h2>บันทึกการชำระเงิน</h2>
    <form class="form-stack" method="post">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <label>ใบแจ้งหนี้
        <select name="invoice_id" required>
          <?php foreach ($invoices as $invoice): ?>
            <?php $balance = (float) $invoice['total_amount'] - (float) $invoice['paid_amount']; ?>
            <option value="<?= (int) $invoice['id'] ?>"><?= h($invoice['invoice_no'] . ' - ' . $invoice['student_code'] . ' ' . $invoice['first_name'] . ' ' . $invoice['last_name'] . ' คงเหลือ ' . money($balance)) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>วันที่ชำระ <input type="date" name="payment_date" value="<?= h(date('Y-m-d')) ?>" required></label>
      <label>จำนวนเงิน <input type="number" step="0.01" min="0" name="amount" required></label>
      <label>วิธีชำระ
        <select name="payment_method">
          <option value="cash">เงินสด</option>
          <option value="transfer">โอนเงิน</option>
          <option value="card">บัตร</option>
        </select>
      </label>
      <button class="button" type="submit">บันทึกชำระเงิน</button>
    </form>
  </article>
  <article class="card">
    <h2>ประวัติการชำระเงิน</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>ใบเสร็จ</th><th>ใบแจ้งหนี้</th><th>นักเรียน</th><th>วันที่</th><th>จำนวนเงิน</th><th>วิธี</th></tr></thead>
        <tbody>
          <?php foreach ($payments as $payment): ?>
            <tr>
              <td><?= h($payment['receipt_no']) ?></td>
              <td><?= h($payment['invoice_no']) ?></td>
              <td><?= h($payment['student_code'] . ' - ' . $payment['first_name'] . ' ' . $payment['last_name']) ?></td>
              <td><?= h($payment['payment_date']) ?></td>
              <td><?= money((float) $payment['amount']) ?></td>
              <td><?= h($payment['payment_method']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
