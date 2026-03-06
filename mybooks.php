<?php
require 'config.php'; requireLogin(); $user = currentUser($pdo);
if (isset($_GET['return'])) {
  $id = (int)$_GET['return']; $stmt = $pdo->prepare('SELECT * FROM borrowings WHERE id = ? AND user_id = ?'); $stmt->execute([$id, $user['id']]); $b = $stmt->fetch();
  if ($b && $b['status'] !== 'returned') {
    $today = date('Y-m-d'); $late = 0.00;
    if ($today > $b['due_date']) { $due = new DateTime($b['due_date']); $now = new DateTime($today); $daysLate = (int)$now->diff($due)->format('%a'); $stmtBk = $pdo->prepare('SELECT price_per_day FROM books WHERE id = ?'); $stmtBk->execute([$b['book_id']]); $price = $stmtBk->fetchColumn(); $late = $daysLate * ($price * 0.5); }
    $pdo->beginTransaction(); try { $upd = $pdo->prepare('UPDATE borrowings SET returned_at = ?, late_fee = ?, status = ? WHERE id = ?'); $upd->execute([$today, $late, 'returned', $id]); $upd2 = $pdo->prepare('UPDATE books SET available_copies = available_copies + 1 WHERE id = ?'); $upd2->execute([$b['book_id']]); $pdo->commit(); } catch (Exception $e) { $pdo->rollBack(); }
  }
  header('Location: mybooks.php'); exit;
}
$stmt = $pdo->prepare('SELECT br.*, bk.title, bk.author FROM borrowings br JOIN books bk ON br.book_id = bk.id WHERE br.user_id = ? ORDER BY br.created_at DESC'); $stmt->execute([$user['id']]); $rows = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset='utf-8'><title>My Borrowed Books</title><link rel='stylesheet' href='styles.css'></head>
<body>
<div class='container'>
  <h2 style='color:var(--text)'>My Tickets</h2>
  <a href='index.php' style='color:var(--text)'>Back to home</a>
  <table class='table'><thead><tr><th>Book</th><th>Rented</th><th>Due</th><th>Status</th><th>Paid</th><th>Late Fee</th><th>Action</th></tr></thead><tbody>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?=htmlspecialchars($r['title'])?></td>
        <td><?=$r['rented_at']?></td>
        <td><?=$r['due_date']?></td>
        <td><?=$r['status']?></td>
        <td><?= $r['paid'] ? 'Yes' : 'No' ?></td>
        <td>₹<?=number_format($r['late_fee'],2)?></td>
        <td><?php if(!$r['paid']): ?><a class='btn small' href='payment.php?bid=<?=$r['id']?>'>Pay</a><?php elseif($r['status'] !== 'returned'): ?><a class='btn small' href='?return=<?=$r['id']?>' onclick='return confirm("Return this book?")'>Return</a><?php else: ?>—<?php endif; ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
</body>
</html>