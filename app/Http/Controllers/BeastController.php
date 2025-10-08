<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateBeastRequest;
use App\Http\Requests\UpdateBeastRequest;
use App\Models\Beast;
use App\Repositories\Beast\Interfaces\BeastRepositoryInterface;
use App\Repositories\Cage\Interfaces\CageRepositoryInterface;
use App\Services\Beast\DTO\DeleteBeastDTO;
use App\Services\Beast\DTO\UpdateBeastDTO;
use App\Services\Beast\Interfaces\BeastServiceInterface;
use Illuminate\Http\Request;

class BeastController extends Controller
{

    public function showForm(
        CageRepositoryInterface $cageRepository,
        ?Beast $beast = null,
    ): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        $cages = $cageRepository->getAll();

        return view('beast.form', ['beast' => $beast, 'cages' => $cages]);
    }

    public function create(
        CreateBeastRequest $createBeastRequest,
        BeastServiceInterface $beastService
    ): \Illuminate\Http\RedirectResponse
    {
        $result = $beastService->create($createBeastRequest->getData());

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
        Beast $beast,
        BeastServiceInterface $beastService
    ): \Illuminate\Http\RedirectResponse
    {
        $result = $beastService->delete(new DeleteBeastDTO($beast->id));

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
        Beast $beast,
        UpdateBeastRequest $updateBeastRequest,
        BeastServiceInterface $beastService
    ): \Illuminate\Http\RedirectResponse
    {
        $result = $beastService->update(new UpdateBeastDTO(
            $beast->id,
            $updateBeastRequest->input('cage_id'),
            $updateBeastRequest->input('species'),
            $updateBeastRequest->input('name'),
            $updateBeastRequest->input('age'),
            $updateBeastRequest->input('description'),
            $updateBeastRequest->file('image')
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
