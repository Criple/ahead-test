<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCageRequest;
use App\Http\Requests\UpdateCageRequest;
use App\Models\Cage;
use App\Services\Cage\DTO\DeleteCageDTO;
use App\Services\Cage\DTO\UpdateCageDTO;
use App\Services\Cage\Interfaces\CageServiceInterface;
use Illuminate\Http\Request;

class CageController extends Controller
{

    public function showForm(?Cage $cage = null): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        return view('cage.form', ['cage' => $cage]);
    }

    public function create(
        CreateCageRequest $createCageRequest,
        CageServiceInterface $cageService
    ): \Illuminate\Http\RedirectResponse
    {
        $result = $cageService->create($createCageRequest->getData());

        return redirect()
            ->route('index')
            ->with(
                'success',
                $result->succes,
            )
            ->with(
                'message',
                $result->message
            );
    }

    public function delete(
        Cage $cage,
        CageServiceInterface $cageService
    ): \Illuminate\Http\RedirectResponse
    {
        $result = $cageService->delete(new DeleteCageDTO($cage->id));

        return redirect()
            ->route('index')
            ->with(
                'success',
                $result->succes,
            )
            ->with(
                'message',
                $result->message
            );
    }

    public function update(
        Cage $cage,
        UpdateCageRequest $updateCageRequest,
        CageServiceInterface $cageService
    ): \Illuminate\Http\RedirectResponse
    {
        $result = $cageService->update(new UpdateCageDTO(
            $cage->id,
            $updateCageRequest->input('name'),
            $updateCageRequest->input('capacity')
        ));

        return redirect()
            ->route('index')
            ->with(
                'success',
                $result->succes,
            )
            ->with(
                'message',
                $result->message
            );
    }
}
