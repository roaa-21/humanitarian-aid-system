<?php
/** Boundary: ReportsPage. */
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../controller/ReportController.php';
requireAnyRole(['Administrator', 'Aid Worker']);

$type = $_GET['type'] ?? '';

pageStart('Reports');
?>
<form method="get">
  <label for="type">Report type</label>
  <select id="type" name="type">
    <option value="requests" <?= $type === 'requests' ? 'selected' : '' ?>>Requests by status</option>
    <option value="aid" <?= $type === 'aid' ? 'selected' : '' ?>>Available aid by type</option>
  </select>
  <button type="submit">Generate</button>
</form>
<?php
if ($type !== '') {
    try {
        $data = (new ReportController())->generateReport($type);
        if (!$data) {
            echo '<p>No data available for this report</p>';
        } else {
            $head = $type === 'aid' ? ['Aid type', 'Quantity'] : ['Status', 'Number of requests'];
            echo '<div class="scroll"><table><tr><th>' . $head[0] . '</th><th>' . $head[1] . '</th></tr>';
            foreach ($data as $name => $total) {
                echo '<tr><td>' . h($name) . '</td><td>' . h($total) . '</td></tr>';
            }
            echo '</table></div>';
        }
    } catch (PDOException $e) {
        showMessage('The report could not be generated, please try again');
    }
}
pageEnd();
