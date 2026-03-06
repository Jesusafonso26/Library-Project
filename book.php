<?php
require 'config.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?'); $stmt->execute([$id]); $book = $stmt->fetch();
if (!$book) { header('Location: index.php'); exit; }
$user = currentUser($pdo); $errors = []; $messages = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!$user) { header('Location: login.php'); exit; }
  $days = max(1, (int)$_POST['days']); $rented_at = date('Y-m-d'); $due_date = date('Y-m-d', strtotime("+$days days"));
  $price_total = round($book['price_per_day'] * $days, 2);
  if ($book['available_copies'] < 1) $errors[] = 'Not available.';
  if (empty($errors)) {
    $pdo->beginTransaction();
    try {
      $ins = $pdo->prepare('INSERT INTO borrowings (user_id, book_id, rented_at, due_date, price_total, paid) VALUES (?,?,?,?,?,?)');
      $ins->execute([$user['id'],$book['id'],$rented_at,$due_date,$price_total,0]);
      $borrow_id = $pdo->lastInsertId();
      $upd = $pdo->prepare('UPDATE books SET available_copies = available_copies - 1 WHERE id = ?');
      $upd->execute([$book['id']]);
      $pdo->commit();
      header('Location: payment.php?bid=' . $borrow_id); exit;
    } catch (Exception $e) { $pdo->rollBack(); $errors[] = $e->getMessage(); }
  }
}
?>
<!doctype html>
<html>
<head><meta charset='utf-8'><title><?=htmlspecialchars($book['title'])?></title><link rel='stylesheet' href='styles.css'></head>
<body>
<div class='container'><a href='index.php'>← Back</a><div style='display:flex;gap:20px;margin-top:12px'>
  <div style='width:320px' class='card'><?php if($book['cover_image']): ?><img src='image.php?id=<?=$book['id']?>' style='width:100%;border-radius:8px'><?php endif; ?></div>
  <div style='flex:1'>
    <h2><?=htmlspecialchars($book['title'])?></h2>
    <p class='meta'><?=htmlspecialchars($book['author'])?> • <?=htmlspecialchars($book['category'])?></p>
    <p class='small'><?=nl2br(htmlspecialchars($book['description']))?></p>
    <p class='price'>Price per day: ₹<?=number_format($book['price_per_day'],2)?></p>
    <p class='small'>Available copies: <?=$book['available_copies']?></p>
    <?php if($messages) echo '<div class="notice">'.implode('<br>',$messages).'</div>'; ?>
    <?php if($errors) echo '<div class="errors">'.implode('<br>',$errors).'</div>'; ?>
    <form method='post' style='margin-top:12px;max-width:420px'>
      <div class='form-row'><label class='small'>Days to rent <input type='number' name='days' value='7' min='1' max='60' style='width:120px;margin-left:8px'></label></div>
      <p class='small'>Late fee: ₹<?=number_format($book['price_per_day']*0.5,2)?> per day</p>
      <div style='margin-top:10px'><button class='btn' type='submit'>Rent & Pay</button></div>
    </form>
  </div>
</div></div>
</body>
</html>