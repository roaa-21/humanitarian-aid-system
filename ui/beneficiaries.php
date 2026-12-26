<?php
/** Boundary: BeneficiaryForm. */
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../controller/BeneficiaryController.php';
requireRole('Aid Worker');

$message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$success = true;
$form = ['id' => (int) ($_GET['edit'] ?? 0), 'userId' => '', 'name' => '', 'nationalId' => '',
         'phone' => '', 'address' => '', 'familySize' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['userId', 'name', 'nationalId', 'phone', 'address', 'familySize'] as $field) {
        $form[$field] = trim($_POST[$field] ?? '');
    }
    $form['id'] = (int) ($_POST['id'] ?? 0);
    $success = false;
    try {
        $controller = new BeneficiaryController();
        $result = $form['id'] > 0 ? $controller->updateBeneficiary($form['id'], $form)
                                  : $controller->saveBeneficiary($form);
        if ($result === 'ok') {
            $_SESSION['flash'] = 'The beneficiary was saved';
            header('Location: beneficiaries.php');
            exit;
        }
        $message = $result === 'exists' ? 'Beneficiary already registered'
                 : 'Please fill all fields correctly (national ID: 9 digits)';
    } catch (PDOException $e) {
        $message = 'The beneficiary could not be saved, please try again';
    }
}

$list = Beneficiary::getAll();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $form['id'] > 0) {
    foreach ($list as $b) {
        if ((int) $b['beneficiary_id'] === $form['id']) {
            $form = ['id' => $form['id'], 'userId' => $b['user_id'], 'name' => $b['name'],
                     'nationalId' => $b['national_id'], 'phone' => $b['phone'],
                     'address' => $b['address'], 'familySize' => $b['family_size']];
        }
    }
}
$labels = ['name' => 'Name', 'nationalId' => 'National ID', 'phone' => 'Phone',
           'address' => 'Address', 'familySize' => 'Family size'];

pageStart('Beneficiaries');
showMessage($message, $success);
?>
<form method="post" action="beneficiaries.php" novalidate>
  <input type="hidden" name="id" value="<?= h($form['id']) ?>">
  <?php foreach ($labels as $field => $label): ?>
    <label for="<?= $field ?>"><?= $label ?></label>
    <input type="text" id="<?= $field ?>" name="<?= $field ?>" value="<?= h($form[$field]) ?>">
  <?php endforeach; ?>
  <label for="userId">Login account (optional)</label>
  <select id="userId" name="userId">
    <option value="">No account</option>
    <?php foreach (Beneficiary::availableAccounts($form['id']) as $u): ?>
      <option value="<?= h($u['user_id']) ?>" <?= $u['user_id'] == $form['userId'] ? 'selected' : '' ?>><?= h($u['username']) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit">Save</button>
</form>
<div class="scroll"><table>
  <tr><th>Name</th><th>National ID</th><th>Phone</th><th>Address</th><th>Family</th><th></th></tr>
  <?php foreach ($list as $b): ?>
    <tr><td><?= h($b['name']) ?></td><td><?= h($b['national_id']) ?></td><td><?= h($b['phone']) ?></td>
        <td><?= h($b['address']) ?></td><td><?= h($b['family_size']) ?></td>
        <td><a href="beneficiaries.php?edit=<?= h($b['beneficiary_id']) ?>">Edit</a></td></tr>
  <?php endforeach; ?>
</table></div>
<?php pageEnd();
