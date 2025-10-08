<?php

namespace App\Repositories\Beast\Interfaces;

use App\Models\Beast;
use App\Services\Beast\DTO\CreateBeastDTO;
use App\Services\Beast\DTO\DeleteBeastDTO;
use App\Services\Beast\DTO\GetBeastDTO;
use App\Services\Beast\DTO\UpdateBeastDTO;

interface BeastRepositoryInterface
{
    public function create(CreateBeastDTO $createBeastDTO): bool;

    public function delete(DeleteBeastDTO $deleteBeastDTO): bool;

    public function update(UpdateBeastDTO $updateBeastDTO): bool;

    public function getById(GetBeastDTO $getBeastDTO): Beast|null;

    public function getAllCount(): int;
}
