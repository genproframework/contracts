<?php

declare(strict_types=1);

namespace GenProFramework\Contracts;

/**
 * Controller Interface
 * 
 * Defines the contract for all controllers in the GenPro Framework
 */
interface ControllerInterface
{
    /**
     * Assign a variable to the view
     */
    public function assign(string $name, mixed $value): void;

    /**
     * Display the template
     */
    public function show(string $template, bool $isFullLayout = false): void;

    /**
     * Fetch template content as string
     */
    public function fetch(string $template): string;
}
