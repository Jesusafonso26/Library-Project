<?php
require 'config.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']); $email = trim($_POST['email']);
  $password = $_POST['password']; $confirm = $_POST['confirm'];
  if (!$name || !$email || !$password) $errors[] = 'All fields required.';
  if ($password !== $confirm) $errors[] = 'Passwords do not match.';
  if (empty($errors)) {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?'); $stmt->execute([$email]);
    if ($stmt->fetch()) $errors[] = 'Email already registered.';
    else { $hash = password_hash($password, PASSWORD_DEFAULT);
      $insert = $pdo->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)');
      $insert->execute([$name, $email, $hash]); $_SESSION['user_id'] = $pdo->lastInsertId(); header('Location: index.php'); exit;
    }
  }
}
?>
<!doctype html>
<html>
<head><meta charset='utf-8'><title>Register</title><link rel='stylesheet' href='styles.css'></head>
<body>
<div class='container'>
  <h2>Create account</h2>
  <?php if($errors) echo '<div class="errors">'.implode('<br>',$errors).'</div>'; ?>
  <form method='post'>
    <input name='name' placeholder='Full name' required>
    <input name='email' type='email' placeholder='Email' required>
    <input name='password' type='password' placeholder='Password' required>
    <input name='confirm' type='password' placeholder='Confirm password' required>
    <button class='btn' type='submit'>Register</button>
  </form>
  <p><a href='login.php'>Already have an account? Login</a></p>
</div>
</body>
</html>