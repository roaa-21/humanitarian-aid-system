<?php
/** Boundary: AidRequestForm. */
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../controller/RequestController.php';
require_once __DIR__ . '/../model/Beneficiary.php';
requireRole('Beneficiary');

$error = '';
$confirmation = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $details = [
        'aidType'  => $_POST['aidType'] ?? '',
        'quantity' => trim($_POST['quantity'] ?? ''),
        'notes'    => trim($_POST['notes'] ?? ''),
    ];
    try {
        $beneficiary = Beneficiary::findByUserId($_SESSION['user_id']);
        if ($beneficiary === null) {
            $error = 'Your information is not registered yet';
        } else {
            $id = (new RequestController())->submitRequest((int) $beneficiary['beneficiary_id'], $details);
            if ($id === null) {
                $error = 'Please choose an aid type and enter a valid quantity';
            } else {
                $_SESSION['flash'] = "Your request was submitted. Request number: $id";
                header('Location: submit_request.php');
                exit;
            }
        }
    } catch (PDOException $e) {
        $error = 'The request could not be saved, please try again';
    }
}

pageStart('Submit Aid Request');
showMessage($confirmation, true);
showMessage($error);
?>
<form method="post" novalidate>
  <label for="aidType">Aid type</label>
  <select id="aidType" name="aidType">
    <option value="">Choose...</option>
    <?php foreach (AidItem::TYPES as $type): ?>
      <option><?= h($type) ?></option>
    <?php endforeach; ?>
  </select>
  <label for="quantity">Quantity</label>
  <input type="number" id="quantity" name="quantity" min="1">
  <label for="notes">Notes</label>
  <textarea id="notes" name="notes" rows="3"></textarea>
  <button type="submit">Submit</button>
</form>
<?php pageEnd();
