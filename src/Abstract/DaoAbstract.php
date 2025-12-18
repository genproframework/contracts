<?php

declare(strict_types=1);

namespace GenProFramework\Abstracts;

use GenProFramework\Contracts\DataAccessInterface;

/**
 * Abstract DAO (Data Access Object)
 * 
 * Base class for all DAO classes in GenPro Framework
 */
abstract class DaoAbstract implements DataAccessInterface
{
    /**
     * Database connection
     */
    protected mixed $db = null;

    /**
     * Table name
     */
    protected string $table = '';

    /**
     * Primary key field name
     */
    protected string $primaryKey = 'id';

    /**
     * Current query conditions
     */
    protected string $whereClause = '';
    protected array $whereParams = [];

    /**
     * Constructor
     */
    public function __construct(mixed $db = null)
    {
        $this->db = $db;
    }

    /**
     * Set database connection
     */
    public function setConnection(mixed $db): static
    {
        $this->db = $db;
        return $this;
    }

    /**
     * Start a new query
     */
    public function get(): static
    {
        $this->whereClause = '';
        $this->whereParams = [];
        return $this;
    }

    /**
     * Add WHERE condition
     */
    public function where(string $condition, array $params = []): static
    {
        $this->whereClause = $condition;
        $this->whereParams = $params;
        return $this;
    }

    /**
     * Get single row result
     */
    public function row(): ?array
    {
        $sql = "SELECT * FROM {$this->table}";
        if (!empty($this->whereClause)) {
            $sql .= " WHERE {$this->whereClause}";
        }
        $sql .= " LIMIT 1";

        $stmt = $this->db->Prepare($sql);
        $rs = $this->db->Execute($stmt, $this->whereParams);

        if ($rs && !$rs->EOF) {
            return $rs->fields;
        }
        return null;
    }

    /**
     * Get all rows as array
     */
    public function all(): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if (!empty($this->whereClause)) {
            $sql .= " WHERE {$this->whereClause}";
        }

        $stmt = $this->db->Prepare($sql);
        $rs = $this->db->Execute($stmt, $this->whereParams);

        if ($rs) {
            return $rs->GetRows();
        }
        return [];
    }

    /**
     * Get record by ID
     */
    public function getById(int|string $id): ?array
    {
        return $this->get()
            ->where("{$this->primaryKey} = ?", [$id])
            ->row();
    }

    /**
     * Insert new record
     */
    public function insert(array $data): int|string|false
    {
        $result = $this->db->AutoExecute($this->table, $data, 'INSERT');
        if ($result) {
            return $this->db->Insert_ID();
        }
        return false;
    }

    /**
     * Update existing record
     */
    public function update(int|string $id, array $data): bool
    {
        return (bool) $this->db->AutoExecute(
            $this->table,
            $data,
            'UPDATE',
            "{$this->primaryKey} = " . $this->db->qstr($id)
        );
    }

    /**
     * Delete record
     */
    public function delete(int|string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->Prepare($sql);
        return (bool) $this->db->Execute($stmt, [$id]);
    }

    /**
     * Count records
     */
    public function count(): int
    {
        $sql = "SELECT COUNT(*) as cnt FROM {$this->table}";
        if (!empty($this->whereClause)) {
            $sql .= " WHERE {$this->whereClause}";
        }

        $stmt = $this->db->Prepare($sql);
        $rs = $this->db->Execute($stmt, $this->whereParams);

        if ($rs && !$rs->EOF) {
            return (int) $rs->fields['cnt'];
        }
        return 0;
    }
}
