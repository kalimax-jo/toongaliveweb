<?php

namespace App\Services\Push;

final class PushResult
{
    public function __construct(
        public bool $success,
        public bool $shouldDeleteToken = false,
        public ?int $status = null,
        public ?string $response = null
    ) {
    }

    public static function success(): self
    {
        return new self(true);
    }

    public static function failure(bool $shouldDeleteToken = false, ?int $status = null, ?string $response = null): self
    {
        return new self(false, $shouldDeleteToken, $status, $response);
    }
}
