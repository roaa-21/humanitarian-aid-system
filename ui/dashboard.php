<?php
session_start();
if (!isset($_SESSION['user_id'])) {   // only logged-in users
    header('Location: login.php');
    exit;
}
// Functions of each role, as in the use case diagram.
$menu = [
    'Administrator' => ['Manage Users', 'View Reports'],
    'Aid Worker'    => ['Register and Update Beneficiary', 'Manage Available Aid',
                        'Review Aid Requests', 'View Reports'],
    'Beneficiary'   => ['Submit Aid Request', 'Follow Aid Request Status'],
];
$pages = [   // functions that are already implemented
    'Submit Aid Request'        => 'submit_request.php',
    'Follow Aid Request Status' => 'my_requests.php',
    'Review Aid Requests'       => 'review_requests.php',
    'Manage Available Aid'      => 'aid_stock.php',
    'Register and Update Beneficiary' => 'beneficiaries.php',
    'Manage Users'              => 'users.php',
    'View Reports'              => 'reports.php',
];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="card">
    <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h1>
    <p>Role: <?= htmlspecialchars($role) ?></p>
    <ul>
      <?php foreach ($menu[$role] as $item): ?>
        <li>
          <?php if (isset($pages[$item])): ?>
            <a href="<?= $pages[$item] ?>"><?= htmlspecialchars($item) ?></a>
          <?php else: ?>
            <?= htmlspecialchars($item) ?>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <a href="logout.php">Log out</a>
  </main>
</body>
</html>
