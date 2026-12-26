<?php
/** Boundary: AidStockForm. */
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../controller/AidController.php';
requireRole('Aid Worker');

$controller = new AidController();
$message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$success = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name'     => trim($_POST['name'] ?? ''),
        'type'     => $_POST['type'] ?? '',
        'quantity' => trim($_POST['quantity'] ?? ''),
    ];
    $itemId = (int) ($_POST['itemId'] ?? 0);
    $saved = $itemId > 0 ? $controller->updateAidItem($itemId, $data) : $controller->saveAidItem($data);
    if ($saved) {
        $_SESSION['flash'] = 'The aid item was saved';
        header('Location: aid_stock.php');
        exit;
    }
    $message = 'Please fill all fields with a positive quantity';
    $success = false;
}

$items = $controller->getAllAidItems();
$edit = ['item_id' => 0, 'item_name' => '', 'item_type' => '', 'quantity' => ''];
foreach ($items as $item) {
    if ((int) $item['item_id'] === (int) ($_GET['edit'] ?? 0)) {
        $edit = $item;
    }
}

pageStart('Available Aid');
showMessage($message, $success);
?>
<form method="post" action="aid_stock.php" novalidate>
  <input type="hidden" name="itemId" value="<?= h($edit['item_id']) ?>">
  <label for="name">Item name</label>
  <input type="text" id="name" name="name" value="<?= h($edit['item_name']) ?>">
  <label for="type">Type</label>
  <select id="type" name="type">
    <option value="">Choose...</option>
    <?php foreach (AidItem::TYPES as $type): ?>
      <option <?= $type === $edit['item_type'] ? 'selected' : '' ?>><?= h($type) ?></option>
    <?php endforeach; ?>
  </select>
  <label for="quantity">Quantity</label>
  <input type="number" id="quantity" name="quantity" min="1" value="<?= h($edit['quantity']) ?>">
  <button type="submit">Save</button>
</form>
<div class="scroll"><table>
  <tr><th>Item</th><th>Type</th><th>Quantity</th><th></th></tr>
  <?php foreach ($items as $item): ?>
    <tr><td><?= h($item['item_name']) ?></td><td><?= h($item['item_type']) ?></td>
        <td><?= h($item['quantity']) ?></td>
        <td><a href="aid_stock.php?edit=<?= h($item['item_id']) ?>">Edit</a></td></tr>
  <?php endforeach; ?>
</table></div>
<?php pageEnd();
