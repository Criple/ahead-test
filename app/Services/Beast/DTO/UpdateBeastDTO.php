<?php

declare(strict_types=1);

namespace App\Services\Beast\DTO;

use Illuminate\Http\UploadedFile;

final readonly class UpdateBeastDTO
{
    public function __construct(
        public int $id,
        public int $cageId,
        public string $species,
        public string $name,
        public int $age,
        public ?string $description = null,
        public ?UploadedFile $image = null,
    )
    {}
}
