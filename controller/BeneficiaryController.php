<?php
require_once __DIR__ . '/../model/Beneficiary.php';

/** Control: beneficiary logic. */
class BeneficiaryController
{
    /** Adds a new beneficiary. Returns 'ok', 'invalid' or 'exists'. */
    public function saveBeneficiary(array $data): string
    {
        if (!$this->validateData($data)) {
            return 'invalid';
        }
        if ($this->searchBeneficiary($data['nationalId']) !== null) {
            return 'exists';
        }
        Beneficiary::createBeneficiary($data);
        return 'ok';
    }

    /** Updates an existing beneficiary. Returns 'ok', 'invalid' or 'exists'. */
    public function updateBeneficiary(int $id, array $data): string
    {
        if (!$this->validateData($data)) {
            return 'invalid';
        }
        $found = $this->searchBeneficiary($data['nationalId']);
        if ($found !== null && (int) $found['beneficiary_id'] !== $id) {
            return 'exists';
        }
        Beneficiary::updateBeneficiary($id, $data);
        return 'ok';
    }

    public function searchBeneficiary(string $nationalId): ?array
    {
        return Beneficiary::findByNationalId($nationalId);
    }

    private function validateData(array $d): bool
    {
        return $d['name'] !== '' && $d['address'] !== ''
            && preg_match('/^\d{9}$/', $d['nationalId']) === 1
            && preg_match('/^\d{9,15}$/', $d['phone']) === 1
            && filter_var($d['familySize'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;
    }
}
