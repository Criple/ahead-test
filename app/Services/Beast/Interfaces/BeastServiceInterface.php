<?php

namespace App\Services\Beast\Interfaces;

use App\Services\Beast\DTO\CreateBeastDTO;
use App\Services\Beast\DTO\DeleteBeastDTO;
use App\Services\Beast\DTO\UpdateBeastDTO;
use App\Services\DTO\ResponseDTO;

interface BeastServiceInterface
{
    public function create(CreateBeastDTO $createBeastDTO): ResponseDTO;

    public function delete(DeleteBeastDTO $deleteBeastDTO): ResponseDTO;

    public function update(UpdateBeastDTO $updateBeastDTO): ResponseDTO;

    public function deleteOldFileImage(UpdateBeastDTO $updateBeastDTO): void;
}
