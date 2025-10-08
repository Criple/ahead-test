<?php

declare(strict_types=1);

namespace App\Services\Beast\DTO;

final readonly class DeleteBeastDTO
{
    public function __construct(
        public int $id,
    )
    {}
}
