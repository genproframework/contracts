<?php

declare(strict_types=1);

namespace GenProFramework\Abstracts;

use GenProFramework\Contracts\ServiceInterface;

/**
 * Abstract Service
 * 
 * Base class for service/API classes in GenPro Framework
 */
abstract class ServiceAbstract implements ServiceInterface
{
    /**
     * Database connection
     */
    protected mixed $db = null;

    /**
     * Request payload
     */
    protected ?array $payload = null;

    /**
     * Request headers
     */
    protected ?array $headers = null;

    /**
     * Constructor
     */
    public function __construct(mixed $db = null)
    {
        $this->db = $db;
    }

    /**
     * Set HTTP response code
     */
    public function setResponseCode(int $code): void
    {
        http_response_code($code);
    }

    /**
     * Get payload value from request
     */
    public function getPayload(string $key, mixed $default = null): mixed
    {
        $payload = $this->generateInput();
        return $payload[$key] ?? $default;
    }

    /**
     * Get all payload as array
     */
    public function getPayloadArray(): array
    {
        return $this->generateInput();
    }

    /**
     * Get HTTP header value
     */
    public function getHeader(string $key, string $default = ''): string
    {
        $headers = $this->generateHeaders();
        return $headers[$key] ?? $default;
    }

    /**
     * Send JSON response
     */
    protected function json(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    /**
     * Send success response
     */
    protected function success(mixed $data = null, string $message = 'Success'): void
    {
        $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * Send error response
     */
    protected function error(string $message = 'Error', int $statusCode = 400, mixed $data = null): void
    {
        $this->json([
            'success' => false,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Generate input from request body
     */
    protected function generateInput(): array
    {
        if ($this->payload === null) {
            $contentType = $this->getHeader('content-type');
            
            // Get content-type without charset
            $length = strpos($contentType, ';');
            $length = empty($length) ? strlen($contentType) : $length;
            $contentType = substr($contentType, 0, $length);

            switch ($contentType) {
                case 'application/json':
                    $this->payload = json_decode(file_get_contents('php://input'), true) ?? [];
                    break;
                default:
                    $this->payload = $_POST;
                    break;
            }
        }

        return $this->payload ?? [];
    }

    /**
     * Generate headers from request
     */
    protected function generateHeaders(): array
    {
        if ($this->headers === null) {
            if (function_exists('getallheaders')) {
                $this->headers = array_change_key_case(getallheaders());
            } else {
                // Fallback for servers without getallheaders
                $headers = [];
                foreach ($_SERVER as $name => $value) {
                    if (str_starts_with($name, 'HTTP_')) {
                        $headerName = str_replace(' ', '-', strtolower(str_replace('_', ' ', substr($name, 5))));
                        $headers[$headerName] = $value;
                    }
                }
                $this->headers = $headers;
            }
        }

        return $this->headers ?? [];
    }
}
