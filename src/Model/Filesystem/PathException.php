<?php

namespace App\Model\Filesystem;

use RuntimeException;
use Throwable;

class PathException extends RuntimeException
{
    public function __construct(string $message, string $path, ?\Throwable $previous = null)
    {
        parent::__construct(sprintf('%s (path: %s)', $message, $path), 0, $previous);
    }
}
