<?php

declare(strict_types=1);

namespace App\Services\DTO;

final readonly class ResponseDTO
{
    public function __construct(
        public bool $succes = true,
        public string $message = '',
    )
    {}
}
