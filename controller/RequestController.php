<?php
require_once __DIR__ . '/../model/AidRequest.php';
require_once __DIR__ . '/../model/AidItem.php';

/** Control: aid request logic. */
class RequestController
{
    /** Returns the new request id, or null if the data is invalid. */
    public function submitRequest(int $beneficiaryId, array $details): ?int
    {
        if (!$this->validateData($details)) {
            return null;
        }
        return AidRequest::createRequest($beneficiaryId, $details);
    }

    private function validateData(array $d): bool
    {
        return in_array($d['aidType'], AidItem::TYPES, true)
            && filter_var($d['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;
    }

    public function getRequests(int $beneficiaryId): array
    {
        return AidRequest::findByBeneficiary($beneficiaryId);
    }

    public function getPendingRequests(): array
    {
        return AidRequest::findByStatus('Pending');
    }

    /** Returns 'ok', 'unavailable' or 'invalid'. */
    public function updateStatus(int $requestId, string $status): string
    {
        $request = AidRequest::findById($requestId);
        if ($request === null || $request['status'] !== 'Pending'
                || !in_array($status, ['Approved', 'Rejected'], true)) {
            return 'invalid';
        }
        if ($status === 'Approved') {
            $available = AidItem::stockByType($request['aid_type'])
                       - AidRequest::approvedQuantity($request['aid_type']);
            if ($request['quantity'] > $available) {
                return 'unavailable';
            }
        }
        AidRequest::setStatus($requestId, $status);
        return 'ok';
    }
}
