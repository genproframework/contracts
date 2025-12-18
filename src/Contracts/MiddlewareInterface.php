<?php

declare(strict_types=1);

namespace GenProFramework\Contracts;

/**
 * Middleware Interface
 * 
 * Defines the contract for HTTP middleware
 */
interface MiddlewareInterface
{
    /**
     * Handle the incoming request
     * 
     * @return bool True to continue, false to halt
     */
    public function handle(): bool;
}
