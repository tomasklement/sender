<?php

namespace App\Interface;

interface AuthenticatorInterface
{
    public function authenticate(): bool;
}
