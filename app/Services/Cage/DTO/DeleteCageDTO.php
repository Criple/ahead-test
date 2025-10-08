<?php

declare(strict_types=1);

namespace App\Services\Cage\DTO;

final readonly class DeleteCageDTO
{
    public function __construct(
        public int $id,
    )
    {}
}
