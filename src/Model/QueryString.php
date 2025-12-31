<?php

namespace App\Model;

use App\Enum\CoreUrlParam;

class QueryString
{
    /** @var string[] */
    private array $queryStringParams;

    /**
     * @param mixed[] $queryStringParams
     */
    public function __construct(
        array $queryStringParams,
        private Runtime $runtime,
    ) {
        $this->queryStringParams = array_filter($queryStringParams, fn($value) => is_string($value));
    }

    public function getNotificationName(): string
    {
        return $this->getParamByName(CoreUrlParam::NotificationName->value);
    }

    public function getPassword(): string
    {
        return $this->getParamByName(CoreUrlParam::Password->value);
    }

    /** @return string[] */
    public function getAdditionalParams(): array
    {
        $params = [];
        foreach ($this->queryStringParams as $paramName => $paramValue) {
            if (!in_array($paramName, $this->getFixedParamNames(), true)) {
                $params[$paramName] = $paramValue;
            }
        }

        return $params;
    }

    public function getParamByName(string $param): string
    {
        $paramValue = $this->queryStringParams[$param] ?? '';

        if (empty($paramValue)) {
            $this->runtime->exit(400, "Missing required URL parameter: \"{$param}\"");
        }

        return $paramValue;
    }

    /** @return string[] */
    private function getFixedParamNames(): array
    {
        return array_map(fn(CoreUrlParam $param) => $param->value, CoreUrlParam::cases());
    }
}
