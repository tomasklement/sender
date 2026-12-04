<?php

use App\Interface\AuthenticatorInterface;
use App\Model\BearerToken;
use App\Model\RequestHeaders;

/**
 * Sample authentication plugin.
 * To use this plugin, copy it to "./Auth.php" and change by your preferences.
 * It must implement the AuthenticatorInterface interface.
 *
 * This sample expects the token in the request header:
 *   Authorization: Bearer [your token]
 */
class Auth implements AuthenticatorInterface
{
    private const string TOKEN = 'sample_token';

    public function __construct(private RequestHeaders $headers)
    {
    }

    public function authenticate(): bool
    {
        // hash_equals() compares in constant time, so the token cannot be guessed by measuring response time
        return hash_equals(self::TOKEN, (new BearerToken($this->headers))->getValue());
    }
}

return function (RequestHeaders $headers): AuthenticatorInterface {
    return new Auth($headers);
};
