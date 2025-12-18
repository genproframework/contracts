<?php

declare(strict_types=1);

namespace GenProFramework\Abstracts;

/**
 * Abstract Model
 * 
 * Base class for Model classes in GenPro Framework
 * Models encapsulate business logic and work with DAOs
 */
abstract class ModelAbstract
{
    /**
     * Model name
     */
    protected ?string $modelName = null;

    /**
     * Database connection
     */
    protected mixed $db = null;

    /**
     * Constructor
     */
    public function __construct(mixed $db = null)
    {
        $this->db = $db;
        $this->modelName = $this->extractModelName();
        $this->setFetchMode('BOTH');
    }

    /**
     * Extract model name from class name
     */
    protected function extractModelName(): string
    {
        $className = get_class($this);
        $pos = stripos($className, 'Model');
        return $pos !== false ? substr($className, 0, $pos) : $className;
    }

    /**
     * Set database fetch mode
     */
    public function setFetchMode(string $mode): void
    {
        if ($this->db === null) {
            return;
        }

        match ($mode) {
            'NUM' => $this->db->SetFetchMode(ADODB_FETCH_NUM),
            'ASSOC' => $this->db->SetFetchMode(ADODB_FETCH_ASSOC),
            default => $this->db->SetFetchMode(ADODB_FETCH_BOTH),
        };
    }

    /**
     * Execute query and count rows
     */
    public function queryTotalRow(string $sql, array $params = []): int
    {
        $stmt = $this->db->Prepare($sql);
        $rs = $this->db->Execute($stmt, $params);
        return $rs ? $rs->RecordCount() : 0;
    }

    /**
     * Convert array to option array (key => value)
     */
    public function getAsOptionArray(array $arr, string $key, string $val): array
    {
        $result = [];
        foreach ($arr as $item) {
            if (isset($item[$key], $item[$val])) {
                $result[$item[$key]] = $item[$val];
            }
        }
        return $result;
    }

    /**
     * Rebuild database array structure
     */
    public function rebuildDbArray(array $data): array
    {
        if (empty($data)) {
            return [];
        }

        $result = [];
        $keys = array_keys($data);
        $values = array_values($data[$keys[0]] ?? []);
        $totalValues = count($values);

        foreach ($keys as $field) {
            for ($i = 0; $i < $totalValues; $i++) {
                $result[$i][$field] = $data[$field][$i] ?? null;
            }
        }

        return $result;
    }

    /**
     * Rebuild UI array structure
     */
    public function rebuildUiArray(array $data): array
    {
        if (empty($data)) {
            return [];
        }

        $result = [];
        $totalItems = count($data);

        for ($i = 0; $i < $totalItems; $i++) {
            foreach ($data[$i] as $field => $value) {
                $result[$field][$i] = $value;
            }
        }

        return $result;
    }

    /**
     * Read CSV file data
     */
    public function getCsvData(string $filename, bool $indexed = true): array
    {
        if ($indexed) {
            $csv = array_map('str_getcsv', file($filename, FILE_SKIP_EMPTY_LINES));
            unset($csv[0]); // Remove header
            return $csv;
        }

        $file = fopen($filename, 'r');
        if ($file === false) {
            return [];
        }

        $headers = fgetcsv($file);
        $csv = [];

        while (($row = fgetcsv($file)) !== false) {
            $item = [];
            foreach ($row as $key => $value) {
                $item[$headers[$key] ?? $key] = $value ?: null;
            }
            $csv[] = $item;
        }

        fclose($file);
        return $csv;
    }
}
