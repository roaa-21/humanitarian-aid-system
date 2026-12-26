<?php
/** Boundary: LoginForm. */
session_start();
require_once __DIR__ . '/../controller/AuthController.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message = 'Please enter username and password';
    } else {
        try {
            $user = (new AuthController())->login($username, $password);
            if ($user !== null) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user->userId;
                $_SESSION['username'] = $user->username;
                $_SESSION['role'] = $user->role;
                header('Location: dashboard.php');
                exit;
            }
            $message = 'Invalid username or password';
        } catch (PDOException $e) {
            $message = 'Unable to connect to the database, please try again';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log in - Humanitarian Aid Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="card">
    <h1>Humanitarian Aid Management System</h1>
    <form method="post" novalidate>
      <label for="username">Username</label>
      <input type="text" id="username" name="username">
      <label for="password">Password</label>
      <input type="password" id="password" name="password">
      <button type="submit">Login</button>
    </form>
    <?php if ($message !== ''): ?>
      <p class="error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
  </main>
</body>
</html>
