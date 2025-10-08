<?php

namespace App\Repositories\Beast;

use App\Models\Beast;
use App\Repositories\Beast\Interfaces\BeastRepositoryInterface;
use App\Services\Beast\DTO\CreateBeastDTO;
use App\Services\Beast\DTO\DeleteBeastDTO;
use App\Services\Beast\DTO\GetBeastDTO;
use App\Services\Beast\DTO\UpdateBeastDTO;

class BeastRepository implements BeastRepositoryInterface
{

    public function create(CreateBeastDTO $createBeastDTO): bool
    {
        if (Beast::create([
            'cage_id' => $createBeastDTO->cageId,
            'species' => $createBeastDTO->species,
            'name' => $createBeastDTO->name,
            'age' => $createBeastDTO->age,
            'description' => $createBeastDTO->description,
            'image_path' => $createBeastDTO->image?->store('uploads', 'public')
        ])) {
            return true;
        }

        return false;
    }

    public function delete(DeleteBeastDTO $deleteBeastDTO): bool
    {
        return Beast::destroy($deleteBeastDTO->id);
    }

    public function update(UpdateBeastDTO $updateBeastDTO): bool
    {
        if (Beast::updateOrCreate(
            ['id' => $updateBeastDTO->id],
            [
                'cage_id' => $updateBeastDTO->cageId,
                'species' => $updateBeastDTO->species,
                'name' => $updateBeastDTO->name,
                'age' => $updateBeastDTO->age,
                'description' => $updateBeastDTO->description,
                'image_path' => $updateBeastDTO->image?->store('uploads', 'public')
            ]
        )) {
            return true;
        }

        return false;
    }

    public function getById(GetBeastDTO $getBeastDTO): Beast|null
    {
        return Beast::where('id', $getBeastDTO->id)->first();
    }

    public function getAllCount(): int
    {
        return Beast::get()->count() ?? 0;
    }

}
