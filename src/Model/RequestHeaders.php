<?php

namespace App\Model;

use App\Exception\InvalidCallException;

class RequestHeaders
{
    /** @var array<string, string> Header values indexed by lowercase name (HTTP header names are case-insensitive) */
    private array $headers = [];

    /**
     * @param array<mixed> $headers
     */
    public function __construct(array $headers)
    {
        foreach ($headers as $name => $value) {
            if (is_string($name) && is_string($value)) {
                $this->headers[strtolower($name)] = $value;
            }
        }
    }

    public function hasHeader(string $name): bool
    {
        return ($this->headers[strtolower($name)] ?? '') !== '';
    }

    public function getHeaderByName(string $name): string
    {
        if (!$this->hasHeader($name)) {
            throw new InvalidCallException("Missing required header: \"{$name}\"", 400);
        }

        return $this->headers[strtolower($name)];
    }
}
