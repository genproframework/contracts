<?php

declare(strict_types=1);

namespace GenProFramework\Abstracts;

use GenProFramework\Contracts\ControllerInterface;
use GenProFramework\Contracts\ViewInterface;

/**
 * Abstract Controller
 * 
 * Base class for all controllers in GenPro Framework
 * 
 * @deprecated Use AbstractController instead (alias for backward compatibility)
 */
abstract class ControllerAbstract implements ControllerInterface
{
    protected ?object $model = null;
    protected ?ViewInterface $view = null;
    protected ?string $moduleName = null;
    protected ?string $module = null;
    protected string $moduleFullPath = '';
    protected string $viewPath = '';
    protected string $customViewPath = '';
    protected array $jsList = [];
    protected array $cssList = [];

    /**
     * Assign a variable to the view
     */
    public function assign(string $name, mixed $value): void
    {
        if ($this->view !== null) {
            $this->view->assign($name, $value);
        }
    }

    /**
     * Assign multiple variables at once
     */
    public function assignArray(array $variables): void
    {
        foreach ($variables as $item) {
            if (isset($item[0], $item[1])) {
                $this->assign($item[0], $item[1]);
            }
        }
    }

    /**
     * Display the template
     */
    public function show(string $template, bool $isFullLayout = false): void
    {
        $this->showHtml($template, $isFullLayout);
    }

    /**
     * Display HTML template with layout options
     */
    abstract protected function showHtml(string $template, bool $isFullLayout = false): void;

    /**
     * Fetch template content as string
     */
    public function fetch(string $template): string
    {
        if ($this->view !== null) {
            return $this->view->fetch($this->viewPath . $template . '.tpl');
        }
        return '';
    }

    /**
     * Add JavaScript file to load
     */
    public function addJavascript(string $path): void
    {
        $this->jsList[] = $path;
    }

    /**
     * Add CSS file to load
     */
    public function addCss(string $path): void
    {
        $this->cssList[] = $path;
    }

    /**
     * Load registered JavaScript files
     */
    protected function loadJavascripts(): void
    {
        $this->assign('GP_APP_JAVASCRIPTS', $this->jsList ?: null);
    }

    /**
     * Load registered CSS files
     */
    protected function loadCss(): void
    {
        $this->assign('GP_APP_CSS', $this->cssList ?: []);
    }

    /**
     * Run middleware stack
     */
    protected function runMiddleware(array $middlewares): void
    {
        foreach ($middlewares as $middlewareClass) {
            (new $middlewareClass())->handle();
        }
    }
}
