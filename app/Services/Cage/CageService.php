<?php

namespace App\Services\Cage;

use App\Repositories\Cage\Interfaces\CageRepositoryInterface;
use App\Services\Cage\DTO\CreateCageDTO;
use App\Services\Cage\DTO\DeleteCageDTO;
use App\Services\Cage\DTO\GetCageDTO;
use App\Services\Cage\DTO\UpdateCageDTO;
use App\Services\Cage\Interfaces\CageServiceInterface;
use App\Services\DTO\ResponseDTO;

class CageService implements CageServiceInterface
{

    public function __construct(
        private CageRepositoryInterface $cageRepository,
    )
    {
        $this->cageRepository = app(CageRepositoryInterface::class);
    }

    public function create(
        CreateCageDTO $createCageDTO,
    ): ResponseDTO
    {
        return new ResponseDTO(
            $this->cageRepository->create($createCageDTO),
            'Cage created successfully'
        );
    }

    public function delete(
        DeleteCageDTO $deleteCageDTO,
    ): ResponseDTO
    {
        if ($this->cageRepository->getBeastsCount(new GetCageDTO($deleteCageDTO->id)) > 0)
        {
            return new ResponseDTO(
                false,
                'Cage delete failed!'
            );
        }

        return new ResponseDTO(
            $this->cageRepository->delete($deleteCageDTO),
            'Cage deleted successfully'
        );
    }

    public function update(
        UpdateCageDTO $updateCageDTO,
    ): ResponseDTO
    {
        if ($this->cageRepository->getBeastsCount(new GetCageDTO($updateCageDTO->id)) > $updateCageDTO->capacity)
        {
            return new ResponseDTO(
                false,
                'Cage update failed!'
            );
        }

        return new ResponseDTO(
            $this->cageRepository->update($updateCageDTO),
            'Cage updated successfully'
        );
    }

    public function getAllWithAnimals(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->cageRepository->getAllWithAnimals();
    }

}
