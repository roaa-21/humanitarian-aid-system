<?php
/** Boundary: ReviewRequestsPage. */
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../controller/RequestController.php';
requireRole('Aid Worker');

$controller = new RequestController();
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $result = $controller->updateStatus((int) ($_POST['requestId'] ?? 0), $_POST['status'] ?? '');
        if ($result === 'ok') {
            $message = 'The request status was updated';
            $success = true;
        } elseif ($result === 'unavailable') {
            $message = 'Warning: the requested quantity is not available. The request stays Pending';
        } else {
            $message = 'This request can no longer be changed';
        }
    } catch (PDOException $e) {
        $message = 'The status could not be saved, please try again';
    }
}

pageStart('Aid Requests');
showMessage($message, $success);
$list = $controller->getPendingRequests();
if (!$list): ?>
  <p>No pending requests</p>
<?php else: ?>
  <div class="scroll"><table>
    <tr><th>No.</th><th>Beneficiary</th><th>Family</th><th>Aid type</th><th>Quantity</th><th>Notes</th><th>Decision</th></tr>
    <?php foreach ($list as $r): ?>
    <tr>
      <td><?= h($r['request_id']) ?></td><td><?= h($r['name']) ?></td><td><?= h($r['family_size']) ?></td>
      <td><?= h($r['aid_type']) ?></td><td><?= h($r['quantity']) ?></td><td><?= h($r['notes']) ?></td>
      <td>
        <form method="post" class="inline">
          <input type="hidden" name="requestId" value="<?= h($r['request_id']) ?>">
          <button name="status" value="Approved">Approve</button>
          <button name="status" value="Rejected" class="danger">Reject</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table></div>
<?php endif;
pageEnd();
