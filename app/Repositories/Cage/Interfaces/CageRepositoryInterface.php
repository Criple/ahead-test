<?php

namespace App\Repositories\Cage\Interfaces;

use App\Models\Cage;
use App\Services\Cage\DTO\CreateCageDTO;
use App\Services\Cage\DTO\DeleteCageDTO;
use App\Services\Cage\DTO\GetCageDTO;
use App\Services\Cage\DTO\UpdateCageDTO;

interface CageRepositoryInterface
{
    public function create(CreateCageDTO $createCageDTO): bool;

    public function delete(DeleteCageDTO $deleteCageDTO): bool;

    public function update(UpdateCageDTO $updateCageDTO): bool;

    public function getById(GetCageDTO $getCageDTO): Cage|null;

    public function getBeastsCount(GetCageDTO $getCageDTO): int|null;

    public function getAll(): \Illuminate\Database\Eloquent\Collection;

    public function getAllWithAnimals(): \Illuminate\Database\Eloquent\Collection;
}
