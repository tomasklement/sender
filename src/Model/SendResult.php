<?php

namespace App\Model;

use RuntimeException;
use Stringable;

class SendResult implements Stringable
{
    public const SUCCESS = 'success';
    public const PARTIAL = 'partial';
    public const FAILURE = 'failure';

    private function __construct(
        public readonly int $successCount,
        public readonly int $allCount,
    ) {
    }

    public static function create(int $successCount, int $allCount): self
    {
        return new self($successCount, $allCount);
    }

    public function getResultType(): string
    {
        if ($this->successCount === $this->allCount) {
            return self::SUCCESS;
        }

        if ($this->successCount > 0) {
            return self::PARTIAL;
        }

        return self::FAILURE;
    }

    public function getResultHttpCode(): string
    {
        return match ($this->getResultType()) {
            self::SUCCESS => '200',
            self::PARTIAL => '200',
            self::FAILURE => '500',
            default => throw new RuntimeException('Unknown result type'),
        };
    }

    public function __toString(): string
    {
        return $this->getResultType() . ', ' . $this->successCount . '/' . $this->allCount . ' sent';
    }
}
