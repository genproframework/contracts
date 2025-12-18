<?php

declare(strict_types=1);

namespace GenProFramework\Contracts;

/**
 * View/Template Engine Interface
 * 
 * Defines the contract for template engine implementations
 */
interface ViewInterface
{
    /**
     * Assign a variable to the template
     */
    public function assign(string $name, mixed $value): void;

    /**
     * Display a template
     */
    public function display(string $template): void;

    /**
     * Fetch template content as string
     */
    public function fetch(string $template): string;

    /**
     * Set template directory
     */
    public function setTemplateDir(string|array $dir): void;

    /**
     * Add template directory
     */
    public function addTemplateDir(string $dir, ?string $key = null): void;

    /**
     * Register a plugin/modifier
     */
    public function registerPlugin(string $type, string $name, callable $callback): void;
}
