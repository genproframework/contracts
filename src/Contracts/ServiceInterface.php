<?php

declare(strict_types=1);

namespace GenProFramework\Contracts;

/**
 * Service Interface
 * 
 * Defines the contract for service classes
 */
interface ServiceInterface
{
    /**
     * Get payload value from request
     */
    public function getPayload(string $key, mixed $default = null): mixed;

    /**
     * Get all payload as array
     */
    public function getPayloadArray(): array;

    /**
     * Get HTTP header value
     */
    public function getHeader(string $key, string $default = ''): string;
}
