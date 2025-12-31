<?php

namespace App\Model;

class Runtime
{
    public function exit(int $code, string $message): void
    {
        http_response_code($code);
        exit($message);
    }
}
