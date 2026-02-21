<?php

declare(strict_types=1);

namespace NexusCommerce\Api;

/**
 * Normalize record arrays for API output: date fields (null if invalid), integer IDs, Y/N to boolean.
 * Configure field names per your schema.
 */
class FieldNormalizer
{
    /** @var string[] */
    private array $dateFields;

    /** @var string[] */
    private array $idFields;

    /** @var string[] */
    private array $booleanFields;

    public function __construct(
        array $dateFields = [],
        array $idFields = [],
        array $booleanFields = []
    ) {
        $this->dateFields = $dateFields;
        $this->idFields = $idFields;
        $this->booleanFields = $booleanFields;
    }

    /**
     * Default date field names (extend via constructor if needed).
     */
    public static function defaultDateFields(): array
    {
        return [
            'StartDate', 'EndDate', 'GraduationDate', 'DateVerified', 'Birthdate',
            'DateCompleted', 'ExpirationDate', 'DateIssued', 'CreatedAt', 'UpdatedAt',
        ];
    }

    /**
     * Normalize a list of records.
     * @param array<int, array<string, mixed>> $rows
     * @return array<int, array<string, mixed>>
     */
    public function normalizeRows(array $rows): array
    {
        $out = [];
        foreach ($rows as $row) {
            $out[] = $this->normalizeRow($row);
        }
        return $out;
    }

    /**
     * Normalize a single record.
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    public function normalizeRow(array $row): array
    {
        $result = [];
        $dateFields = array_merge(self::defaultDateFields(), $this->dateFields);
        $idFields = $this->idFields;
        $boolFields = $this->booleanFields;

        foreach ($row as $key => $value) {
            if (in_array($key, $idFields, true)) {
                $result[$key] = is_numeric($value) ? (int) $value : null;
            } elseif (in_array($key, $dateFields, true)) {
                $result[$key] = $this->normalizeDate($value);
            } elseif (in_array($key, $boolFields, true)) {
                $result[$key] = $this->normalizeBoolean($value);
            } else {
                $result[$key] = $value === '' || $value === '--' ? null : $value;
            }
        }
        return $result;
    }

    private function normalizeDate($value)
    {
        if ($value === null || $value === '' || $value === '0000-00-00' || $value === '0000-00-00 00:00:00') {
            return null;
        }
        return $value;
    }

    private function normalizeBoolean($value): bool
    {
        if ($value === 'Y' || $value === true || $value === '1') {
            return true;
        }
        return false;
    }
}
