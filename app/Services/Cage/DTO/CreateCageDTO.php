<?php

declare(strict_types=1);

namespace App\Services\Cage\DTO;

final readonly class CreateCageDTO
{
    public function __construct(
        public string $name,
        public int $capacity = 1,
    )
    {

    }
}
