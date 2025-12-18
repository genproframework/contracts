<?php

declare(strict_types=1);

namespace GenProFramework\Contracts;

/**
 * Data Access Interface
 * 
 * Defines the contract for all DAO classes in the GenPro Framework
 */
interface DataAccessInterface
{
    /**
     * Get records with optional conditions
     */
    public function get(): static;

    /**
     * Add WHERE condition
     */
    public function where(string $condition, array $params = []): static;

    /**
     * Get single row result
     */
    public function row(): ?array;

    /**
     * Get all rows as array
     */
    public function all(): array;

    /**
     * Get record by primary key ID
     */
    public function getById(int|string $id): ?array;

    /**
     * Insert new record
     */
    public function insert(array $data): int|string|false;

    /**
     * Update existing record
     */
    public function update(int|string $id, array $data): bool;

    /**
     * Delete record
     */
    public function delete(int|string $id): bool;

    /**
     * Count records
     */
    public function count(): int;
}
