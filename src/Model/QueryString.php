<?php

namespace App\Model;

use App\Exception\InvalidCallException;
use App\Model\QueryString\Enum\CoreUrlParam;

class QueryString
{
    /** @var array<string, string> */
    private array $queryStringParams;

    /**
     * @param array<mixed> $queryStringParams
     */
    public function __construct(
        array $queryStringParams,
    ) {
        /** @var array<string, string> $filtered */
        $filtered = array_filter($queryStringParams, fn($value) => is_string($value));
        $this->queryStringParams = $filtered;
    }

    public function getNotificationName(): string
    {
        return $this->getParamByName(CoreUrlParam::NotificationName->value);
    }

    public function getPassword(): string
    {
        return $this->getParamByName(CoreUrlParam::Password->value);
    }

    /** @return array<string, string> */
    public function getAdditionalParams(): array
    {
        $params = [];
        foreach ($this->queryStringParams as $paramName => $paramValue) {
            if (!in_array($paramName, $this->getFixedParamNames(), true)) {
                $params[$paramName] = (string) $paramValue;
            }
        }

        return $params;
    }

    public function getParamByName(string $param): string
    {
        $paramValue = $this->queryStringParams[$param] ?? '';

        if (empty($paramValue)) {
            throw new InvalidCallException("Missing required URL parameter: \"{$param}\"", 400);
        }

        return $paramValue;
    }

    /** @return string[] */
    private function getFixedParamNames(): array
    {
        return array_map(fn(CoreUrlParam $param) => $param->value, CoreUrlParam::cases());
    }
}
