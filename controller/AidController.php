<?php
require_once __DIR__ . '/../model/AidItem.php';

/** Control: available aid logic. */
class AidController
{
    public function saveAidItem(array $data): bool
    {
        if (!$this->validateData($data)) {
            return false;
        }
        AidItem::createAidItem($data);
        return true;
    }

    public function updateAidItem(int $itemId, array $data): bool
    {
        if (!$this->validateData($data)) {
            return false;
        }
        AidItem::updateAidItem($itemId, $data);
        return true;
    }

    public function getAllAidItems(): array
    {
        return AidItem::getAll();
    }

    private function validateData(array $d): bool
    {
        return $d['name'] !== ''
            && in_array($d['type'], AidItem::TYPES, true)
            && filter_var($d['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;
    }
}
