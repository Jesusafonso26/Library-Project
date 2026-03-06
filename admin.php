<?php require 'config.php'; $user = currentUser($pdo); if (!$user || !$user['is_admin']) { header('Location: index.php'); exit; } $stmt = $pdo->query('SELECT br.*, u.name as user_name, bk.title as book_title FROM borrowings br JOIN users u ON br.user_id = u.id JOIN books bk ON br.book_id = bk.id ORDER BY br.created_at DESC'); $rows = $stmt->fetchAll(); ?>
<!doctype html>
<html>
<head><meta charset='utf-8'><title>Admin - Borrowings</title><link rel='stylesheet' href='styles.css'></head>
<body>
<div class='container'><h2>All Borrowings</h2><a href='index.php'>Home</a><table class='table'><thead><tr><th>#</th><th>User</th><th>Book</th><th>Rented</th><th>Due</th><th>Returned</th><th>Status</th><th>Late Fee</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?=$r['id']?></td><td><?=htmlspecialchars($r['user_name'])?></td><td><?=htmlspecialchars($r['book_title'])?></td><td><?=$r['rented_at']?></td><td><?=$r['due_date']?></td><td><?=$r['returned_at'] ?? '—'?></td><td><?=$r['status']?></td><td>₹<?=number_format($r['late_fee'],2)?></td></tr><?php endforeach; ?></tbody></table></div>
</body>
</html>