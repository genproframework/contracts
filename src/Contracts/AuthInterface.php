<?php

declare(strict_types=1);

namespace GenProFramework\Contracts;

/**
 * Authentication Interface
 * 
 * Defines the contract for authentication implementations
 */
interface AuthInterface
{
    /**
     * Attempt to authenticate a user
     */
    public function attempt(string $username, string $password): bool;

    /**
     * Check if user is authenticated
     */
    public function check(): bool;

    /**
     * Get current authenticated user
     */
    public function user(): ?array;

    /**
     * Get current user ID
     */
    public function id(): int|string|null;

    /**
     * Logout current user
     */
    public function logout(): void;

    /**
     * Check if user has specific role
     */
    public function hasRole(string $role): bool;

    /**
     * Check if user has specific permission
     */
    public function hasPermission(string $permission): bool;
}
