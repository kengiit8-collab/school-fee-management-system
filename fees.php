<?php

require_once __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = 'จัดการค่าธรรมเนียม';
$activePage = 'fees';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $statement = $pdo->prepare('INSERT INTO fee_items (name, term_name, amount) VALUES (?, ?, ?)');
        $statement->execute([
            trim($_POST['name'] ?? ''),
            trim($_POST['term_name'] ?? ''),
            (float) ($_POST['amount'] ?? 0),
        ]);
        $message = 'เพิ่มค่าธรรมเนียมเรียบร้อยแล้ว';
    }

    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM fee_items WHERE id = ?');
        $statement->execute([(int) ($_POST['id'] ?? 0)]);
        $message = 'ลบค่าธรรมเนียมเรียบร้อยแล้ว';
    }
}

$fees = $pdo->query('SELECT * FROM fee_items ORDER BY term_name DESC, name')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<?php if ($message): ?><div class="notice"><?= h($message) ?></div><?php endif; ?>
<section class="grid split-grid">
  <article class="card">
    <h2>เพิ่มรายการค่าธรรมเนียม</h2>
    <form class="form-stack" method="post">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <input type="hidden" name="action" value="create">
      <label>ชื่อรายการ <input name="name" required></label>
      <label>ภาคเรียน <input name="term_name" value="1/2569" required></label>
      <label>จำนวนเงิน <input type="number" step="0.01" min="0" name="amount" required></label>
      <button class="button" type="submit">บันทึกค่าธรรมเนียม</button>
    </form>
  </article>
  <article class="card">
    <h2>รายการค่าธรรมเนียม</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>รายการ</th><th>ภาคเรียน</th><th>จำนวนเงิน</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($fees as $fee): ?>
            <tr>
              <td><?= h($fee['name']) ?></td>
              <td><?= h($fee['term_name']) ?></td>
              <td><?= money((float) $fee['amount']) ?></td>
              <td>
                <form method="post" onsubmit="return confirm('ยืนยันการลบรายการ?')">
                  <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int) $fee['id'] ?>">
                  <button class="button danger" type="submit">ลบ</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
