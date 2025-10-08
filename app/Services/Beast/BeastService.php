<?php

namespace App\Services\Beast;

use App\Repositories\Beast\Interfaces\BeastRepositoryInterface;
use App\Services\Beast\DTO\CreateBeastDTO;
use App\Services\Beast\DTO\DeleteBeastDTO;
use App\Services\Beast\DTO\GetBeastDTO;
use App\Services\Beast\DTO\UpdateBeastDTO;
use App\Services\Beast\Interfaces\BeastServiceInterface;
use App\Services\DTO\ResponseDTO;
use Illuminate\Support\Facades\Storage;

class BeastService implements BeastServiceInterface
{

    public function __construct(
        private BeastRepositoryInterface $beastRepository,
    )
    {
        $this->beastRepository = app(BeastRepositoryInterface::class);
    }

    public function create(
        CreateBeastDTO $createBeastDTO,
    ): ResponseDTO
    {
        if ($createBeastDTO->image)
        {
            $createBeastDTO->image->store('uploads', 'public');
        }

        return new ResponseDTO(
            $this->beastRepository->create($createBeastDTO),
            'Animal created successfully'
        );
    }

    public function delete(
        DeleteBeastDTO $deleteBeastDTO,
    ): ResponseDTO
    {
        return new ResponseDTO(
            $this->beastRepository->delete($deleteBeastDTO),
            'Animal deleted successfully'
        );
    }

    public function update(
        UpdateBeastDTO $updateBeastDTO,
    ): ResponseDTO
    {
        if ($updateBeastDTO->image)
        {
            $this->deleteOldFileImage($updateBeastDTO);
        }

        return new ResponseDTO(
            $this->beastRepository->update($updateBeastDTO),
            'Animal updated successfully'
        );
    }

    public function deleteOldFileImage(
        UpdateBeastDTO $updateBeastDTO
    ): void
    {
        $beast = $this->beastRepository->getById(new GetBeastDTO($updateBeastDTO->id));
        if ($beast?->image_path && Storage::exists($beast?->image_path)) {
            Storage::delete($beast?->image_path);
        }
    }

}
