<?php
/** Boundary: UserManagementForm. */
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../controller/UserController.php';
requireRole('Administrator');

$controller = new UserController();
$message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$success = true;
$form = ['id' => (int) ($_GET['edit'] ?? 0), 'username' => '', 'password' => '', 'role' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = false;
    try {
        if (isset($_POST['delete'])) {
            if ($controller->deleteUser((int) $_POST['delete'], $_SESSION['user_id'])) {
                $_SESSION['flash'] = 'The user was deleted';
                header('Location: users.php');
                exit;
            }
            $message = 'You cannot delete your own account';
        } else {
            $form = ['id' => (int) ($_POST['id'] ?? 0), 'username' => trim($_POST['username'] ?? ''),
                     'password' => $_POST['password'] ?? '', 'role' => $_POST['role'] ?? ''];
            $result = $form['id'] > 0 ? $controller->updateUser($form['id'], $form)
                                      : $controller->addUser($form);
            if ($result === 'ok') {
                $_SESSION['flash'] = 'The user was saved';
                header('Location: users.php');
                exit;
            }
            $message = $result === 'exists' ? 'Username already exists'
                     : 'Please fill all fields (password: at least 6 characters)';
        }
    } catch (PDOException $e) {
        $message = 'The user could not be changed, please try again';
    }
}

$users = $controller->getAllUsers();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    foreach ($users as $u) {
        if ((int) $u['user_id'] === $form['id']) {
            $form['username'] = $u['username'];
            $form['role'] = $u['role'];
        }
    }
}

pageStart('Users');
showMessage($message, $success);
?>
<form method="post" action="users.php" novalidate>
  <input type="hidden" name="id" value="<?= h($form['id']) ?>">
  <label for="username">Username</label>
  <input type="text" id="username" name="username" value="<?= h($form['username']) ?>" autocomplete="off">
  <label for="password">Password<?= $form['id'] ? ' (leave empty to keep it)' : '' ?></label>
  <input type="password" id="password" name="password" autocomplete="new-password">
  <label for="role">Role</label>
  <select id="role" name="role">
    <option value="">Choose...</option>
    <?php foreach (UserController::ROLES as $role): ?>
      <option <?= $role === $form['role'] ? 'selected' : '' ?>><?= h($role) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit">Save</button>
</form>
<div class="scroll"><table>
  <tr><th>Username</th><th>Role</th><th></th></tr>
  <?php foreach ($users as $u): ?>
    <tr><td><?= h($u['username']) ?></td><td><?= h($u['role']) ?></td>
      <td><form method="post" action="users.php" class="inline"
                onsubmit="return confirm('Delete this user?');">
        <a href="users.php?edit=<?= h($u['user_id']) ?>">Edit</a>
        <button name="delete" value="<?= h($u['user_id']) ?>" class="danger">Delete</button>
      </form></td></tr>
  <?php endforeach; ?>
</table></div>
<?php pageEnd();
