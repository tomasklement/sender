<?php

namespace App\Exception;

/**
 * The request has no valid credentials (HTTP 401).
 */
class UnauthorizedException extends InvalidCallException
{
    private const int HTTP_STATUS = 401;

    /**
     * @param string $challenge Value of the "WWW-Authenticate" response header: the scheme the client should use
     */
    public function __construct(string $message, private readonly string $challenge = 'Bearer')
    {
        parent::__construct($message, self::HTTP_STATUS);
    }

    public function getChallenge(): string
    {
        return $this->challenge;
    }
}
