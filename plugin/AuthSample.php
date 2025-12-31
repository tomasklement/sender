<?php
use App\Interface\AuthenticatorInterface;
use App\Model\QueryString;

/**
 * Sample authentication plugin.
 * To use this plugin, copy it to "./Auth.php" and change by your preferences.
 * It must implement the AuthenticatorInterface interface.
 */
class Auth implements AuthenticatorInterface {
    public function __construct(private QueryString $queryString) {
    }

    public function authenticate(): bool {
        return $this->queryString->getPassword() === 'sample_password';
    }
}

return function (QueryString $queryString): AuthenticatorInterface {
    return new Auth($queryString);
};