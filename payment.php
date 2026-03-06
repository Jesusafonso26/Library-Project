<?php
require 'config.php'; requireLogin(); $user = currentUser($pdo);
$bid = intval($_GET['bid'] ?? 0);
$stmt = $pdo->prepare('SELECT br.*, bk.title, bk.author FROM borrowings br JOIN books bk ON br.book_id = bk.id WHERE br.id = ? AND br.user_id = ?');
$stmt->execute([$bid, $user['id']]); $borrow = $stmt->fetch(); if (!$borrow) { header('Location: index.php'); exit; }
$errors = []; $success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? ''); if (!$name) $errors[] = 'Cardholder name required.';
  // accept any fake card details (relaxed)
  if (empty($errors)) {
    usleep(300000);
    $pdo->beginTransaction();
    try { $upd = $pdo->prepare('UPDATE borrowings SET paid = 1, paid_at = NOW() WHERE id = ?'); $upd->execute([$bid]); $pdo->commit(); $success = true;
      // send receipt (best-effort)
      $to = $user['email']; $subject = 'Payment Receipt - ' . $borrow['title']; $amount = number_format($borrow['price_total'],2);
      $message = "Hello {$user['name']},\n\nThanks for your payment. Book: {$borrow['title']}\nAmount: ₹{$amount}\nPaid at: " . date('Y-m-d H:i:s') . "\n\n(This is a simulated payment.)";
      $headers = 'From: no-reply@colorfullibrary.local' . "\r\n" . 'X-Mailer: PHP/' . phpversion();
      @mail($to, $subject, $message, $headers);
    } catch (Exception $e) { $pdo->rollBack(); $errors[] = $e->getMessage(); }
  }
}
?>
<!doctype html>
<html>
<head><meta charset='utf-8'><title>Payment</title><link rel='stylesheet' href='styles.css'></head>
<body>
<div class='container'><a href='mybooks.php' style='color:var(--text)'>← Back to My Books</a><div style='max-width:640px;margin-top:12px'>
  <h2 style='color:var(--text)'>Pay for: <?=htmlspecialchars($borrow['title'])?></h2>
  <p class='small'>Rented: <?=$borrow['rented_at']?> — Due: <?=$borrow['due_date']?></p>
  <p class='price'>Amount: ₹<?=number_format($borrow['price_total'],2)?></p>
  <?php if($success): ?>
    <div id='payment-success' class='card' style='text-align:center'>
      <div class='success-check'><svg viewBox='0 0 52 52' xmlns='http://www.w3.org/2000/svg'><circle cx='26' cy='26' r='25' fill='none' stroke='#4caf50' stroke-width='2'/><path fill='none' stroke='#4caf50' stroke-width='3' d='M14 27 l7 7 l17 -17'/></svg></div>
      <h3>Payment accepted — test mode</h3>
      <p class='small'>Receipt sent to <strong><?=htmlspecialchars($user['email'])?></strong> (if email works).</p>
      <p><a class='btn' href='mybooks.php'>View My Tickets</a></p>
    </div>
  <?php else: ?>
    <?php if($errors) echo '<div class="errors">'.implode('<br>',$errors).'</div>'; ?>
    <form method='post' data-payment='true' style='margin-top:12px'>
      <div class='card' style='padding:12px;text-align:left'>
        <label class='small'>Cardholder name <input name='name' placeholder='Full name'></label>
        <label class='small'>Card number <input name='card' placeholder='Any fake card e.g., 4242 4242 4242 4242'></label>
        <div style='display:flex;gap:8px'><label class='small'>Expiry <input name='exp' placeholder='MM/YY'></label><label class='small'>CVC <input name='cvc' placeholder='123'></label></div>
        <p class='small'>This is a simulated payment system — any card details are accepted for testing. No real charges.</p>
        <button class='btn' type='submit'>Pay ₹<?=number_format($borrow['price_total'],2)?></button>
      </div>
    </form>
  <?php endif; ?>
</div></div>
<div id='pay-overlay' class='pay-overlay'></div>
<script src='script.js'></script>
</body>
</html>