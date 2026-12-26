<?php
require_once __DIR__ . '/../model/AidRequest.php';
require_once __DIR__ . '/../model/AidItem.php';

/** Control: builds the reports. */
class ReportController
{
    public function generateReport(string $reportType): array
    {
        return $reportType === 'aid' ? $this->getStockLevels() : $this->getRequestStatistics();
    }

    private function getRequestStatistics(): array
    {
        return AidRequest::countByStatus();
    }

    private function getStockLevels(): array
    {
        return AidItem::getStockLevels();
    }
}
