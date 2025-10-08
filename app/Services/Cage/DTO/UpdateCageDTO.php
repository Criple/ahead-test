<?php

declare(strict_types=1);

namespace App\Services\Cage\DTO;

final readonly class UpdateCageDTO
{
    public function __construct(
        public int $id,
        public string $name,
        public int $capacity = 1,
    )
    {}
}
