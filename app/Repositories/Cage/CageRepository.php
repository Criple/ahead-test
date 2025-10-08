<?php

namespace App\Repositories\Cage;

use App\Models\Cage;
use App\Repositories\Cage\Interfaces\CageRepositoryInterface;
use App\Services\Cage\DTO\CreateCageDTO;
use App\Services\Cage\DTO\DeleteCageDTO;
use App\Services\Cage\DTO\GetCageDTO;
use App\Services\Cage\DTO\UpdateCageDTO;

class CageRepository implements CageRepositoryInterface
{

    public function create(CreateCageDTO $createCageDTO): bool
    {
        if (Cage::create([
            'name' => $createCageDTO->name,
            'capacity' => $createCageDTO->capacity
        ])) {
            return true;
        }

        return false;
    }

    public function delete(DeleteCageDTO $deleteCageDTO): bool
    {
        return Cage::destroy($deleteCageDTO->id);
    }

    public function update(UpdateCageDTO $updateCageDTO): bool
    {
        if (Cage::updateOrCreate(
            ['id' => $updateCageDTO->id],
            [
                'name' => $updateCageDTO->name,
                'capacity' => $updateCageDTO->capacity
            ]
        )) {
            return true;
        }

        return false;
    }

    public function getById(GetCageDTO $getCageDTO): Cage|null
    {
        return Cage::where('id', $getCageDTO->id)->first();
    }

    public function getBeastsCount(GetCageDTO $getCageDTO): int|null
    {
        return $this->getById($getCageDTO)?->beasts()->count();
    }

    public function getAll(): \Illuminate\Database\Eloquent\Collection
    {
        return Cage::get();
    }

    public function getAllWithAnimals(): \Illuminate\Database\Eloquent\Collection
    {
        return Cage::with('beasts')->get();
    }

}
