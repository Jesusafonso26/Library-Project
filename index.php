<?php
require 'config.php';
$user = currentUser($pdo);
$stmt = $pdo->query('SELECT * FROM books ORDER BY created_at DESC LIMIT 12');
$books = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset='utf-8'><title>Library — Home</title><link rel='stylesheet' href='styles.css'></head>
<body>
<header class='header'><h1>Colorful Library</h1><nav><?php if($user): ?><span>Hi, <?=htmlspecialchars($user['name'])?></span> <a href='mybooks.php'>My Books</a> <?php if($user['is_admin']): ?><a href='admin.php'>Admin</a><?php endif; ?><a href='logout.php'>Logout</a><?php else: ?><a href='login.php'>Login</a> <a href='register.php'>Register</a><?php endif; ?></nav></header>
<main class='container'>
  <section class='hero'><div><h2>Discover knowledge — rent books affordably</h2><p class='small'>Browse featured books below.</p></div><div class='cta'>Start reading ✨</div></section>
  <section class='book-grid'>
    <?php foreach($books as $b): ?>
      <article class='book-card'>
        <div class='cover'><?php if($b['cover_image']): ?><img src='image.php?id=<?=$b['id']?>' alt='<?=htmlspecialchars($b['title'])?>'><?php else: ?><div style='padding:10px'>No cover</div><?php endif; ?></div>
        <h3><?=htmlspecialchars($b['title'])?></h3>
        <p class='meta'><?=htmlspecialchars($b['author'])?> — <?=htmlspecialchars($b['category'])?></p>
        <p class='small'><?=substr(htmlspecialchars($b['description'] ?? ''),0,120)?>...</p>
        <div style='display:flex;justify-content:space-between;align-items:center;margin-top:6px'>
          <div><div class='price'>₹<?=number_format($b['price_per_day'],2)?>/day</div><div class='small'>Available: <?=$b['available_copies']?></div></div>
          <div><a class='btn' href='book.php?id=<?=$b['id']?>'>View</a></div>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
</main>
<script src='script.js'></script>
</body>
</html>