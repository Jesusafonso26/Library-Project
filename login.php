<?php
require 'config.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']); $password = $_POST['password'];
  $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?'); $stmt->execute([$email]); $user = $stmt->fetch();
  if ($user && password_verify($password, $user['password_hash'])) { $_SESSION['user_id'] = $user['id']; header('Location: index.php'); exit; }
  else $errors[] = 'Invalid credentials.';
}
?>
<!doctype html>
<html>
<head><meta charset='utf-8'><title>Login</title><link rel='stylesheet' href='styles.css'></head>
<body>
<div class='container'>
  <h2>Login</h2>
  <?php if($errors) echo '<div class="errors">'.implode('<br>',$errors).'</div>'; ?>
  <form method='post'>
    <input name='email' type='email' placeholder='Email' required>
    <input name='password' type='password' placeholder='Password' required>
    <button class='btn' type='submit'>Login</button>
  </form>
  <p><a href='register.php'>Create account</a> | <a href='forgot.php'>Forgot Password?</a></p>
</div>
</body>
</html>