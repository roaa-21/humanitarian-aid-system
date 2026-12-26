<?php
/** Boundary: RequestStatusPage. */
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../controller/RequestController.php';
require_once __DIR__ . '/../model/Beneficiary.php';
requireRole('Beneficiary');

pageStart('My Requests');
try {
    $beneficiary = Beneficiary::findByUserId($_SESSION['user_id']);
    $list = $beneficiary === null ? []
          : (new RequestController())->getRequests((int) $beneficiary['beneficiary_id']);
    if (!$list) {
        echo '<p>You have no aid requests yet</p>';
    } else {
        echo '<div class="scroll"><table><tr><th>No.</th><th>Aid type</th><th>Quantity</th><th>Date</th><th>Status</th></tr>';
        foreach ($list as $r) {
            echo '<tr><td>' . h($r['request_id']) . '</td><td>' . h($r['aid_type']) . '</td><td>'
               . h($r['quantity']) . '</td><td>' . h($r['request_date']) . '</td><td>' . h($r['status']) . '</td></tr>';
        }
        echo '</table></div>';
    }
} catch (PDOException $e) {
    showMessage('Unable to load requests, please try again');
}
pageEnd();
