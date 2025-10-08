<?php

namespace App\Services\Cage\Interfaces;

use App\Services\Cage\DTO\CreateCageDTO;
use App\Services\Cage\DTO\DeleteCageDTO;
use App\Services\Cage\DTO\UpdateCageDTO;
use App\Services\DTO\ResponseDTO;

interface CageServiceInterface
{
    public function create(CreateCageDTO $createCageDTO): ResponseDTO;

    public function delete(DeleteCageDTO $deleteCageDTO): ResponseDTO;

    public function update(UpdateCageDTO $updateCageDTO): ResponseDTO;

    public function getAllWithAnimals(): \Illuminate\Database\Eloquent\Collection;
}
