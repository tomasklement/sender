<?php

namespace App\Model;

use App\Exception\UnauthorizedException;

/**
 * Token sent in the "Authorization: Bearer <token>" request header (RFC 6750).
 */
class BearerToken
{
    private const string HEADER = 'Authorization';
    /** Scheme name, optionally followed by whitespace and the token (web servers strip trailing whitespace) */
    private const string PATTERN = '/^Bearer(?:\s+(.*))?$/iD';

    public function __construct(private readonly RequestHeaders $headers)
    {
    }

    public function getValue(): string
    {
        if (!$this->headers->hasHeader(self::HEADER)) {
            throw new UnauthorizedException('Missing Authorization header');
        }

        $authorization = $this->headers->getHeaderByName(self::HEADER);

        if (preg_match(self::PATTERN, $authorization, $matches) !== 1) {
            throw new UnauthorizedException('Authorization header must use the Bearer scheme');
        }

        $token = trim($matches[1] ?? '');

        if ($token === '') {
            throw new UnauthorizedException('Missing bearer token');
        }

        return $token;
    }
}
