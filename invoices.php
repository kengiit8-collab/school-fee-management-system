<?php

require_once __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = 'จัดการใบแจ้งหนี้';
$activePage = 'invoices';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $feeId = (int) ($_POST['fee_item_id'] ?? 0);
        $feeStatement = $pdo->prepare('SELECT amount FROM fee_items WHERE id = ?');
        $feeStatement->execute([$feeId]);
        $amount = (float) $feeStatement->fetchColumn();
        $invoiceNo = 'INV' . date('YmdHis');

        $statement = $pdo->prepare('INSERT INTO invoices (invoice_no, student_id, fee_item_id, total_amount, due_date, created_by) VALUES (?, ?, ?, ?, ?, ?)');
        $statement->execute([
            $invoiceNo,
            (int) ($_POST['student_id'] ?? 0),
            $feeId,
            $amount,
            $_POST['due_date'] ?? date('Y-m-d'),
            current_user()['id'],
        ]);
        $message = 'สร้างใบแจ้งหนี้เรียบร้อยแล้ว';
    }
}

$students = $pdo->query('SELECT id, student_code, first_name, last_name FROM students ORDER BY student_code')->fetchAll();
$fees = $pdo->query('SELECT id, name, term_name, amount FROM fee_items ORDER BY term_name DESC, name')->fetchAll();
$invoices = $pdo->query('
    SELECT i.*, s.student_code, s.first_name, s.last_name, f.name AS fee_name, f.term_name,
           COALESCE(SUM(p.amount), 0) AS paid_amount
    FROM invoices i
    JOIN students s ON s.id = i.student_id
    JOIN fee_items f ON f.id = i.fee_item_id
    LEFT JOIN payments p ON p.invoice_id = i.id
    GROUP BY i.id
    ORDER BY i.id DESC
')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<?php if ($message): ?><div class="notice"><?= h($message) ?></div><?php endif; ?>
<section class="grid split-grid">
  <article class="card">
    <h2>สร้างใบแจ้งหนี้</h2>
    <form class="form-stack" method="post">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <input type="hidden" name="action" value="create">
      <label>นักเรียน
        <select name="student_id" required>
          <?php foreach ($students as $student): ?>
            <option value="<?= (int) $student['id'] ?>"><?= h($student['student_code'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>รายการค่าธรรมเนียม
        <select name="fee_item_id" required>
          <?php foreach ($fees as $fee): ?>
            <option value="<?= (int) $fee['id'] ?>"><?= h($fee['term_name'] . ' - ' . $fee['name'] . ' (' . money((float) $fee['amount']) . ')') ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>กำหนดชำระ <input type="date" name="due_date" value="<?= h(date('Y-m-d', strtotime('+14 days'))) ?>" required></label>
      <button class="button" type="submit">สร้างใบแจ้งหนี้</button>
    </form>
  </article>
  <article class="card">
    <h2>รายการใบแจ้งหนี้</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>เลขที่</th><th>นักเรียน</th><th>รายการ</th><th>ยอดรวม</th><th>ชำระแล้ว</th><th>สถานะ</th></tr></thead>
        <tbody>
          <?php foreach ($invoices as $invoice): ?>
            <?php
              $status = invoice_status((float) $invoice['total_amount'], (float) $invoice['paid_amount']);
              if ($status !== 'paid' && $invoice['due_date'] < date('Y-m-d')) $status = 'overdue';
            ?>
            <tr>
              <td><?= h($invoice['invoice_no']) ?></td>
              <td><?= h($invoice['student_code'] . ' - ' . $invoice['first_name'] . ' ' . $invoice['last_name']) ?></td>
              <td><?= h($invoice['term_name'] . ' - ' . $invoice['fee_name']) ?></td>
              <td><?= money((float) $invoice['total_amount']) ?></td>
              <td><?= money((float) $invoice['paid_amount']) ?></td>
              <td><span class="badge <?= status_class($status) ?>"><?= status_label($status) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
